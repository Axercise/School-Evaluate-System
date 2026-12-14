<?php

namespace Database\Seeders;

use App\Models\AcademicTerm;
use App\Models\Evaluation;
use App\Models\EvaluationAnswer;
use App\Models\EvaluationItem;
use App\Models\EvaluationSubjective;
use App\Models\StudentSubject;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        AcademicTerm::create([
            'academic_year' => 2568,
            'semester' => 2,
            'name' => 'ภาคเรียนที่ 2/2568',
            'is_active' => false,
            'evaluation_open' => false,
        ]);

        $activeTerm = AcademicTerm::create([
            'academic_year' => 2569,
            'semester' => 1,
            'name' => 'ภาคเรียนที่ 1/2569',
            'is_active' => true,
            'evaluation_open' => true,
        ]);

        $admin = User::create([
            'prefix' => 'นาย',
            'firstname' => 'ผู้ดูแล',
            'lastname' => 'ระบบ',
            'class' => null,
            'no' => null,
            'first_pass_id' => '99999',
            'citizen_id_masked' => User::maskCitizenId('1100100000001'),
            'password' => '1100100000001',
            'role' => 'admin',
        ]);

        $teacher1 = User::create([
            'prefix' => 'นางสาว',
            'firstname' => 'สมใจ',
            'lastname' => 'ใจดี',
            'class' => null,
            'no' => null,
            'first_pass_id' => '20001',
            'citizen_id_masked' => User::maskCitizenId('1100200000001'),
            'password' => '1100200000001',
            'role' => 'teacher',
        ]);

        $teacher2 = User::create([
            'prefix' => 'นาย',
            'firstname' => 'วิทยา',
            'lastname' => 'เก่งกล้า',
            'class' => null,
            'no' => null,
            'first_pass_id' => '20002',
            'citizen_id_masked' => User::maskCitizenId('1100200000002'),
            'password' => '1100200000002',
            'role' => 'teacher',
        ]);

        $teacher3 = User::create([
            'prefix' => 'นาง',
            'firstname' => 'สุภา',
            'lastname' => 'รักเรียน',
            'class' => null,
            'no' => null,
            'first_pass_id' => '20003',
            'citizen_id_masked' => User::maskCitizenId('1100200000003'),
            'password' => '1100200000003',
            'role' => 'teacher',
        ]);

        $mockTeacher = User::create([
            'prefix' => 'นางสาว',
            'firstname' => 'คุณครู',
            'lastname' => 'ทดสอบ',
            'class' => null,
            'no' => null,
            'first_pass_id' => '11111',
            'citizen_id_masked' => User::maskCitizenId('1111111111111'),
            'password' => '1111111111111',
            'role' => 'teacher',
        ]);

        $student1 = User::create([
            'prefix' => 'นาย',
            'firstname' => 'ธนภัทร',
            'lastname' => 'สุขสันต์',
            'class' => '4/1',
            'no' => '1',
            'first_pass_id' => '30001',
            'citizen_id_masked' => User::maskCitizenId('1100300000001'),
            'password' => '1100300000001',
            'role' => 'student',
        ]);

        $student2 = User::create([
            'prefix' => 'นางสาว',
            'firstname' => 'พิมพ์ชนก',
            'lastname' => 'ตั้งใจ',
            'class' => '4/1',
            'no' => '2',
            'first_pass_id' => '30002',
            'citizen_id_masked' => User::maskCitizenId('1100300000002'),
            'password' => '1100300000002',
            'role' => 'student',
        ]);

        $student3 = User::create([
            'prefix' => 'นาย',
            'firstname' => 'กิตติพงศ์',
            'lastname' => 'มานะ',
            'class' => '5/1',
            'no' => '1',
            'first_pass_id' => '30003',
            'citizen_id_masked' => User::maskCitizenId('1100300000003'),
            'password' => '1100300000003',
            'role' => 'student',
        ]);

        $mockStudent = User::create([
            'prefix' => 'นาย',
            'firstname' => 'นักเรียน',
            'lastname' => 'ทดสอบ',
            'class' => '4/1',
            'no' => '99',
            'first_pass_id' => '00000',
            'citizen_id_masked' => User::maskCitizenId('0000000000000'),
            'password' => '0000000000000',
            'role' => 'student',
        ]);

        $subjMath = Subject::create(['subject_code' => 'ค31101', 'subject_name' => 'คณิตศาสตร์พื้นฐาน']);
        $subjSci = Subject::create(['subject_code' => 'ว31101', 'subject_name' => 'วิทยาศาสตร์กายภาพ']);
        $subjThai = Subject::create(['subject_code' => 'ท31101', 'subject_name' => 'ภาษาไทย']);
        $subjEng = Subject::create(['subject_code' => 'อ31101', 'subject_name' => 'ภาษาอังกฤษ']);
        $subjComp = Subject::create(['subject_code' => 'ว31181', 'subject_name' => 'วิทยาการคำนวณ']);

        StudentSubject::create(['academic_term_id' => $activeTerm->id, 'class' => '4/1', 'subject_id' => $subjMath->id, 'teacher_id' => $teacher1->id]);
        StudentSubject::create(['academic_term_id' => $activeTerm->id, 'class' => '4/1', 'subject_id' => $subjSci->id, 'teacher_id' => $teacher2->id]);
        StudentSubject::create(['academic_term_id' => $activeTerm->id, 'class' => '4/1', 'subject_id' => $subjThai->id, 'teacher_id' => $teacher3->id]);
        StudentSubject::create(['academic_term_id' => $activeTerm->id, 'class' => '4/1', 'subject_id' => $subjComp->id, 'teacher_id' => $mockTeacher->id]);
        StudentSubject::create(['academic_term_id' => $activeTerm->id, 'class' => '5/1', 'subject_id' => $subjEng->id, 'teacher_id' => $teacher1->id]);
        StudentSubject::create(['academic_term_id' => $activeTerm->id, 'class' => '5/1', 'subject_id' => $subjComp->id, 'teacher_id' => $teacher2->id]);

        $questions = collect([
            'ครูผู้สอนเข้าสอนและเลิกสอนตรงเวลา',
            'ครูผู้สอนอธิบายเนื้อหาได้อย่างชัดเจนและเข้าใจง่าย',
            'ครูผู้สอนเปิดโอกาสให้นักเรียนซักถามและแสดงความคิดเห็น',
            'ครูผู้สอนใช้สื่อและกิจกรรมการเรียนการสอนที่น่าสนใจ',
            'ครูผู้สอนมีความยุติธรรมในการวัดและประเมินผล',
        ])->map(fn (string $text, int $idx) => EvaluationItem::create([
            'sort_order' => $idx + 1,
            'question' => $text,
            'is_active' => true,
        ]));

        $seedEvaluations = [
            [$student1, $teacher1, $subjMath, [5, 4, 5, 4, 5], 'ครูสอนเข้าใจง่ายมากครับ อธิบายละเอียดดี'],
            [$student2, $teacher1, $subjMath, [4, 5, 4, 5, 4], 'อยากให้มีแบบฝึกหัดทบทวนก่อนสอบเพิ่มเติมค่ะ'],
            [$student2, $teacher2, $subjSci, [5, 5, 4, 5, 5], 'การทดลองสนุกและช่วยให้เข้าใจบทเรียนมากขึ้นค่ะ'],
            [$student2, $mockTeacher, $subjComp, [5, 4, 5, 5, 4], 'ตัวอย่างข้อเสนอแนะสำหรับบัญชีครูทดสอบ 11111'],
        ];

        foreach ($seedEvaluations as [$student, $teacher, $subject, $scores, $comment]) {
            $eval = Evaluation::create([
                'academic_term_id' => $activeTerm->id,
                'student_id' => $student->id,
                'teacher_id' => $teacher->id,
                'subject_id' => $subject->id,
            ]);

            foreach ($questions as $idx => $item) {
                EvaluationAnswer::create([
                    'evaluation_id' => $eval->id,
                    'item_id' => $item->id,
                    'score' => $scores[$idx],
                ]);
            }

            EvaluationSubjective::create([
                'evaluation_id' => $eval->id,
                'content' => $comment,
            ]);
        }
    }
}
