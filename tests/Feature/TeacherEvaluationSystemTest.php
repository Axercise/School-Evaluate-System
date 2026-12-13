<?php

namespace Tests\Feature;

use App\Models\AcademicTerm;
use App\Models\Evaluation;
use App\Models\EvaluationAnswer;
use App\Models\EvaluationItem;
use App\Models\EvaluationSubjective;
use App\Models\StudentSubject;
use App\Models\Subject;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TeacherEvaluationSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_login_page_loads_and_passwords_are_hashed_with_masked_citizen_ids(): void
    {
        $this->get('/')->assertOk()->assertSee('เข้าสู่ระบบ');

        $student = User::where('first_pass_id', '30001')->firstOrFail();
        $this->assertNotSame('1100300000001', $student->password);
        $this->assertTrue(Hash::check('1100300000001', $student->password));
        $this->assertSame('1-1003-XXXXX-00-1', $student->citizen_id_masked);
    }

    public function test_role_based_login_and_logout_and_password_change(): void
    {
        // Invalid credentials rejected
        $this->post('/login', [
            'first_pass_id' => '30001',
            'password' => 'wrongpassword',
        ])->assertSessionHasErrors('first_pass_id');

        // Student login redirects to /student
        $this->post('/login', [
            'first_pass_id' => '30001',
            'password' => '1100300000001',
        ])->assertRedirect(route('student.dashboard'));

        $this->assertAuthenticated();

        // Change password
        $this->put(route('account.password.update'), [
            'current_password' => '1100300000001',
            'password' => 'newsecret123',
            'password_confirmation' => 'newsecret123',
        ])->assertRedirect(route('student.dashboard'));

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();

        // New password works
        $this->post('/login', [
            'first_pass_id' => '30001',
            'password' => 'newsecret123',
        ])->assertRedirect(route('student.dashboard'));
    }

    public function test_unauthenticated_and_cross_role_access_is_blocked(): void
    {
        // Guests blocked from every mutating & viewing endpoint
        $this->post(route('admin.users.store'), ['firstname' => 'Hacker'])->assertRedirect(route('login'));
        $this->post(route('admin.subjects.store'), ['subject_code' => 'X1'])->assertRedirect(route('login'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('teacher.dashboard'))->assertRedirect(route('login'));
        $this->get(route('student.dashboard'))->assertRedirect(route('login'));

        $student = User::where('first_pass_id', '30001')->firstOrFail();
        $teacher = User::where('first_pass_id', '20001')->firstOrFail();
        $admin = User::where('first_pass_id', '99999')->firstOrFail();

        // Student cannot touch admin or teacher zones
        $this->actingAs($student)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($student)->post(route('admin.users.store'), [])->assertForbidden();
        $this->actingAs($student)->get(route('teacher.dashboard'))->assertForbidden();

        // Teacher cannot touch admin or student zones
        $this->actingAs($teacher)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($teacher)->get(route('student.dashboard'))->assertForbidden();

        // Admin cannot enter student/teacher-only zones
        $this->actingAs($admin)->get(route('student.dashboard'))->assertForbidden();
        $this->actingAs($admin)->get(route('teacher.dashboard'))->assertForbidden();
    }

    public function test_student_can_submit_evaluation_with_xss_escaping_and_cannot_double_submit_or_cross_class(): void
    {
        $student1 = User::where('first_pass_id', '30001')->firstOrFail(); // class 4/1
        $activeTerm = AcademicTerm::active();

        // Assignment for 4/1 science (not yet evaluated by student1)
        $sciSubject = Subject::where('subject_code', 'ว31101')->firstOrFail();
        $assignment41 = StudentSubject::where('academic_term_id', $activeTerm->id)
            ->where('class', '4/1')
            ->where('subject_id', $sciSubject->id)
            ->firstOrFail();

        // Assignment for 5/1 (different class -> must 403!)
        $assignment51 = StudentSubject::where('academic_term_id', $activeTerm->id)
            ->where('class', '5/1')
            ->firstOrFail();

        $this->actingAs($student1)->get(route('student.evaluate.create', $assignment51))->assertForbidden();

        $items = EvaluationItem::active()->get();
        $scores = [];
        foreach ($items as $item) {
            $scores[$item->id] = 5;
        }

        // Invalid score rejected
        $badScores = $scores;
        $badScores[$items->first()->id] = 9;
        $this->actingAs($student1)
            ->post(route('student.evaluate.store', $assignment41), [
                'scores' => $badScores,
                'content' => 'ทดสอบ',
            ])
            ->assertSessionHasErrors("scores.{$items->first()->id}");

        // Valid submission with XSS payload
        $xssPayload = '<script>alert("xss")</script> การสอนดีมาก';
        $this->actingAs($student1)
            ->post(route('student.evaluate.store', $assignment41), [
                'scores' => $scores,
                'content' => $xssPayload,
            ])
            ->assertRedirect(route('student.dashboard'))
            ->assertSessionHas('success');

        // Double submit blocked
        $this->actingAs($student1)
            ->post(route('student.evaluate.store', $assignment41), [
                'scores' => $scores,
                'content' => 'ซ้ำ',
            ])
            ->assertRedirect(route('student.dashboard'))
            ->assertSessionHas('error');

        // Teacher 2 sees escaped HTML, NEVER raw <script>
        $teacher2 = User::where('first_pass_id', '20002')->firstOrFail();
        $response = $this->actingAs($teacher2)->get(route('teacher.subjects.show', $sciSubject));
        $response->assertOk();
        $response->assertDontSee('<script>alert("xss")</script>', false);
        $response->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', false);

        // Teacher 2 CANNOT see Teacher 1's Math subject scores (Zero IDOR)
        $mathSubject = Subject::where('subject_code', 'ค31101')->firstOrFail();
        $this->actingAs($teacher2)
            ->get(route('teacher.subjects.show', $mathSubject))
            ->assertOk()
            ->assertSee('ยังไม่มีข้อมูลผลการประเมิน');
    }

    public function test_closed_term_blocks_student_evaluation(): void
    {
        $activeTerm = AcademicTerm::active();
        $activeTerm->update(['evaluation_open' => false]);

        $student1 = User::where('first_pass_id', '30001')->firstOrFail();
        $assignment = StudentSubject::where('academic_term_id', $activeTerm->id)
            ->where('class', '4/1')
            ->skip(1)
            ->firstOrFail();

        $this->actingAs($student1)
            ->get(route('student.evaluate.create', $assignment))
            ->assertRedirect(route('student.dashboard'))
            ->assertSessionHas('error');
    }

    public function test_admin_full_crud_leading_zero_preservation_csv_import_and_export(): void
    {
        $admin = User::where('first_pass_id', '99999')->firstOrFail();

        // Dashboard renders cleanly
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();

        // Term create & toggle
        $this->actingAs($admin)->post(route('admin.terms.store'), [
            'academic_year' => 2569,
            'semester' => 2,
        ])->assertRedirect(route('admin.terms.index'));
        $this->assertDatabaseHas('academic_terms', ['academic_year' => 2569, 'semester' => 2]);

        // Subject create, update, delete
        $this->actingAs($admin)->post(route('admin.subjects.store'), [
            'subject_code' => 'ส31101',
            'subject_name' => 'สังคมศึกษา',
        ])->assertRedirect(route('admin.subjects.index'));
        $subject = Subject::where('subject_code', 'ส31101')->firstOrFail();

        $this->actingAs($admin)->put(route('admin.subjects.update', $subject), [
            'subject_code' => 'ส31101',
            'subject_name' => 'สังคมศึกษาพื้นฐาน',
        ])->assertRedirect(route('admin.subjects.index'));
        $this->assertDatabaseHas('subjects', ['id' => $subject->id, 'subject_name' => 'สังคมศึกษาพื้นฐาน']);

        $this->actingAs($admin)->delete(route('admin.subjects.destroy', $subject))
            ->assertRedirect(route('admin.subjects.index'));
        $this->assertDatabaseMissing('subjects', ['id' => $subject->id]);

        // Leading-zero user ID preserved (fixes legacy intval() bug)
        $this->actingAs($admin)->post(route('admin.users.store'), [
            'prefix' => 'นาย',
            'firstname' => 'ทดสอบ',
            'lastname' => 'ศูนย์นำหน้า',
            'role' => 'student',
            'class' => '4/1',
            'no' => '09',
            'first_pass_id' => '00123',
            'password' => '1100900000123',
        ])->assertRedirect(route('admin.users.index'));

        $leadingZeroUser = User::where('first_pass_id', '00123')->firstOrFail();
        $this->assertSame('00123', $leadingZeroUser->first_pass_id);
        $this->assertSame('1-1009-XXXXX-12-3', $leadingZeroUser->citizen_id_masked);

        // Cannot delete self
        $this->actingAs($admin)->delete(route('admin.users.destroy', $admin))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        // CSV Import
        $csvContent = "prefix,firstname,lastname,class,no,first_pass_id,citizen_id,role\n"
            ."นางสาว,นำเข้า,คนที่หนึ่ง,5/1,12,00456,1100400000456,student\n"
            ."นาย,นำเข้า,ซ้ำ,5/1,13,30001,1100300000001,student\n";
        $csvFile = UploadedFile::fake()->createWithContent('import.csv', $csvContent);

        $this->actingAs($admin)
            ->post(route('admin.users.import.store'), ['csv_file' => $csvFile])
            ->assertRedirect(route('admin.users.import'))
            ->assertSessionHas('success');

        $imported = User::where('first_pass_id', '00456')->firstOrFail();
        $this->assertTrue(Hash::check('1100400000456', $imported->password));

        // CSV Export for Teacher 1 Math
        $teacher1 = User::where('first_pass_id', '20001')->firstOrFail();
        $math = Subject::where('subject_code', 'ค31101')->firstOrFail();

        $export = $this->actingAs($admin)->get(route('admin.users.teacher-evaluation-export', [$teacher1, $math]));
        $export->assertOk();
        $this->assertStringContainsString('text/csv', (string) $export->headers->get('content-type'));
        $this->assertStringContainsString('คณิตศาสตร์พื้นฐาน', $export->streamedContent());
    }
}
