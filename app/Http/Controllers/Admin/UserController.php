<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicTerm;
use App\Models\Evaluation;
use App\Models\EvaluationItem;
use App\Models\StudentSubject;
use App\Models\Subject;
use App\Models\User;
use App\Services\EvaluationSummaryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class UserController extends Controller
{
    public function __construct(private readonly EvaluationSummaryService $summaryService) {}

    public function index(Request $request): View
    {
        $keyword = trim((string) $request->input('keyword', ''));
        $classFilter = trim((string) $request->input('class', ''));
        $roleFilter = trim((string) $request->input('role', ''));

        $users = User::query()
            ->when($keyword !== '', function ($q) use ($keyword) {
                $q->where(function ($sub) use ($keyword) {
                    $sub->where('firstname', 'like', "%{$keyword}%")
                        ->orWhere('lastname', 'like', "%{$keyword}%")
                        ->orWhere('first_pass_id', 'like', "%{$keyword}%");
                });
            })
            ->when($classFilter !== '', fn ($q) => $q->where('class', $classFilter))
            ->when(in_array($roleFilter, ['admin', 'teacher', 'student'], true), fn ($q) => $q->where('role', $roleFilter))
            ->orderByRaw("CASE role WHEN 'admin' THEN 1 WHEN 'teacher' THEN 2 ELSE 3 END")
            ->orderBy('class')
            ->orderByRaw("CASE WHEN no IS NULL OR no = '' THEN 9999 ELSE CAST(no AS SIGNED) END ASC")
            ->orderBy('first_pass_id')
            ->paginate(20)
            ->withQueryString();

        $classes = User::schoolClasses();

        return view('admin.users.index', compact('users', 'keyword', 'classFilter', 'roleFilter', 'classes'));
    }

    public function create(): View
    {
        $prefixes = User::prefixes();
        $classes = User::schoolClasses();

        return view('admin.users.create', compact('prefixes', 'classes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'prefix' => ['nullable', 'string', 'max:50'],
            'firstname' => ['required', 'string', 'max:100'],
            'lastname' => ['required', 'string', 'max:100'],
            'role' => ['required', Rule::in(['admin', 'teacher', 'student'])],
            'class' => ['nullable', 'string', 'max:20', 'required_if:role,student'],
            'no' => ['nullable', 'string', 'max:10'],
            'first_pass_id' => ['required', 'string', 'regex:/^\d{1,20}$/', 'unique:users,first_pass_id'],
            'password' => ['required', 'string', 'min:6', 'max:64'],
        ], [
            'firstname.required' => 'กรุณากรอกชื่อ',
            'lastname.required' => 'กรุณากรอกนามสกุล',
            'class.required_if' => 'กรุณาระบุห้องเรียนสำหรับนักเรียน',
            'first_pass_id.required' => 'กรุณากรอกรหัสประจำตัว',
            'first_pass_id.regex' => 'รหัสประจำตัวต้องเป็นตัวเลขเท่านั้น',
            'first_pass_id.unique' => 'รหัสประจำตัวนี้มีอยู่ในระบบแล้ว',
            'password.required' => 'กรุณากรอกรหัสผ่าน / เลขประจำตัวประชาชน',
            'password.min' => 'รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร',
        ]);

        $rawSecret = trim($validated['password']);

        User::create([
            'prefix' => trim((string) ($validated['prefix'] ?? '')),
            'firstname' => trim($validated['firstname']),
            'lastname' => trim($validated['lastname']),
            'role' => $validated['role'],
            'class' => $validated['role'] === 'student' ? trim((string) $validated['class']) : null,
            'no' => $validated['role'] === 'student' ? trim((string) ($validated['no'] ?? '')) : null,
            'first_pass_id' => trim($validated['first_pass_id']),
            'citizen_id_masked' => preg_match('/^\d{13}$/', $rawSecret) ? User::maskCitizenId($rawSecret) : null,
            'password' => $rawSecret,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'เพิ่มข้อมูลผู้ใช้งานสำเร็จ');
    }

    public function edit(User $user): View
    {
        $prefixes = User::prefixes();
        $classes = User::schoolClasses();

        return view('admin.users.edit', compact('user', 'prefixes', 'classes'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'prefix' => ['nullable', 'string', 'max:50'],
            'firstname' => ['required', 'string', 'max:100'],
            'lastname' => ['required', 'string', 'max:100'],
            'role' => ['required', Rule::in(['admin', 'teacher', 'student'])],
            'class' => ['nullable', 'string', 'max:20', 'required_if:role,student'],
            'no' => ['nullable', 'string', 'max:10'],
            'first_pass_id' => [
                'required',
                'string',
                'regex:/^\d{1,20}$/',
                Rule::unique('users', 'first_pass_id')->ignore($user->id),
            ],
            'password' => ['nullable', 'string', 'min:6', 'max:64'],
        ], [
            'first_pass_id.regex' => 'รหัสประจำตัวต้องเป็นตัวเลขเท่านั้น',
            'first_pass_id.unique' => 'รหัสประจำตัวซ้ำกับผู้ใช้งานอื่น',
            'password.min' => 'รหัสผ่านใหม่ต้องมีอย่างน้อย 6 ตัวอักษร',
        ]);

        $data = [
            'prefix' => trim((string) ($validated['prefix'] ?? '')),
            'firstname' => trim($validated['firstname']),
            'lastname' => trim($validated['lastname']),
            'role' => $validated['role'],
            'class' => $validated['role'] === 'student' ? trim((string) $validated['class']) : null,
            'no' => $validated['role'] === 'student' ? trim((string) ($validated['no'] ?? '')) : null,
            'first_pass_id' => trim($validated['first_pass_id']),
        ];

        $newPassword = trim((string) ($validated['password'] ?? ''));
        if ($newPassword !== '') {
            $data['password'] = $newPassword;
            if (preg_match('/^\d{13}$/', $newPassword)) {
                $data['citizen_id_masked'] = User::maskCitizenId($newPassword);
            }
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'แก้ไขข้อมูลผู้ใช้งานสำเร็จ');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return redirect()->route('admin.users.index')->with('error', 'ไม่สามารถลบบัญชีผู้ดูแลที่กำลังใช้งานอยู่ได้');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'ลบผู้ใช้งานเรียบร้อยแล้ว');
    }

    public function showImport(): View
    {
        return view('admin.users.import');
    }

    public function downloadImportTemplate(): StreamedResponse
    {
        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['prefix', 'firstname', 'lastname', 'class', 'no', 'first_pass_id', 'citizen_id', 'role']);
            fputcsv($out, ['นาย', 'ตัวอย่าง', 'นักเรียน', '4/1', '10', '30101', '1100300000101', 'student']);
            fputcsv($out, ['นางสาว', 'ตัวอย่าง', 'คุณครู', '', '', '20101', '1100200000101', 'teacher']);
            fclose($out);
        }, 'users-import-template.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function importCsv(Request $request): RedirectResponse
    {
        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ], [
            'csv_file.required' => 'กรุณาเลือกไฟล์ CSV',
            'csv_file.mimes' => 'รองรับเฉพาะไฟล์ .csv หรือ .txt เท่านั้น',
        ]);

        $path = $request->file('csv_file')->getRealPath();
        $handle = fopen($path, 'r');
        if (! $handle) {
            return back()->with('error', 'ไม่สามารถอ่านไฟล์ได้');
        }

        $imported = 0;
        $skipped = [];
        $lineNumber = 0;
        $headerMap = null;

        DB::beginTransaction();
        try {
            while (($row = fgetcsv($handle)) !== false) {
                $lineNumber++;
                if ($lineNumber === 1 && isset($row[0])) {
                    $row[0] = preg_replace('/^\xEF\xBB\xBF/', '', $row[0]);
                }

                // Skip empty rows
                if (count(array_filter($row, fn ($v) => trim((string) $v) !== '')) === 0) {
                    continue;
                }

                // Detect header row
                if ($headerMap === null) {
                    $lower = array_map(fn ($v) => strtolower(trim((string) $v)), $row);
                    if (in_array('first_pass_id', $lower, true) && in_array('firstname', $lower, true)) {
                        $headerMap = array_flip($lower);

                        continue;
                    }
                    $headerMap = [
                        'prefix' => 0, 'firstname' => 1, 'lastname' => 2,
                        'class' => 3, 'no' => 4, 'first_pass_id' => 5,
                        'citizen_id' => 6, 'role' => 7,
                    ];
                }

                $get = fn (string $key) => isset($headerMap[$key], $row[$headerMap[$key]])
                    ? trim((string) $row[$headerMap[$key]])
                    : '';

                $prefix = $get('prefix');
                $firstname = $get('firstname');
                $lastname = $get('lastname');
                $class = $get('class');
                $no = $get('no');
                $firstPassId = $get('first_pass_id');
                $citizenId = $get('citizen_id');
                $role = strtolower($get('role')) ?: 'student';

                if ($firstname === '' || $lastname === '' || ! preg_match('/^\d{1,20}$/', $firstPassId) || strlen($citizenId) < 6) {
                    $skipped[] = "แถว {$lineNumber}: ข้อมูลไม่ครบหรือรูปแบบรหัสไม่ถูกต้อง";

                    continue;
                }

                if (! in_array($role, ['admin', 'teacher', 'student'], true)) {
                    $skipped[] = "แถว {$lineNumber}: บทบาท '{$role}' ไม่ถูกต้อง";

                    continue;
                }

                if (User::where('first_pass_id', $firstPassId)->exists()) {
                    $skipped[] = "แถว {$lineNumber}: รหัสประจำตัว {$firstPassId} ซ้ำในระบบ";

                    continue;
                }

                User::create([
                    'prefix' => $prefix,
                    'firstname' => $firstname,
                    'lastname' => $lastname,
                    'class' => $role === 'student' ? $class : null,
                    'no' => $role === 'student' ? $no : null,
                    'first_pass_id' => $firstPassId,
                    'citizen_id_masked' => preg_match('/^\d{13}$/', $citizenId) ? User::maskCitizenId($citizenId) : null,
                    'password' => $citizenId,
                    'role' => $role,
                ]);
                $imported++;
            }
            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            fclose($handle);

            return back()->with('error', 'เกิดข้อผิดพลาดระหว่างนำเข้าข้อมูล: '.$e->getMessage());
        }

        fclose($handle);

        return redirect()
            ->route('admin.users.import')
            ->with('success', "นำเข้าผู้ใช้งานสำเร็จ {$imported} รายการ")
            ->with('import_skipped', $skipped);
    }

    public function studentEvaluations(Request $request, User $user): View
    {
        abort_unless($user->isStudent(), 404);

        $terms = AcademicTerm::query()->orderByDesc('academic_year')->orderByDesc('semester')->get();
        $selectedTerm = $request->filled('term_id')
            ? $terms->firstWhere('id', (int) $request->input('term_id'))
            : AcademicTerm::active();

        $assignments = collect();
        $evaluationsByKey = collect();

        if ($selectedTerm && $user->class) {
            $assignments = StudentSubject::query()
                ->with(['subject', 'teacher'])
                ->where('academic_term_id', $selectedTerm->id)
                ->where('class', $user->class)
                ->orderBy('id')
                ->get();

            $evaluationsByKey = Evaluation::query()
                ->where('academic_term_id', $selectedTerm->id)
                ->where('student_id', $user->id)
                ->get()
                ->keyBy(fn (Evaluation $e) => $e->teacher_id.':'.$e->subject_id);
        }

        $totalSubjects = $assignments->count();
        $completedCount = $assignments->filter(
            fn (StudentSubject $a) => $evaluationsByKey->has($a->teacher_id.':'.$a->subject_id)
        )->count();
        $remainingCount = max(0, $totalSubjects - $completedCount);

        return view('admin.users.student-evaluations', compact(
            'user',
            'terms',
            'selectedTerm',
            'assignments',
            'evaluationsByKey',
            'totalSubjects',
            'completedCount',
            'remainingCount'
        ));
    }

    public function studentEvaluationDetail(User $user, Evaluation $evaluation): View
    {
        abort_unless($user->isStudent() && $evaluation->student_id === $user->id, 404);

        $evaluation->load(['subject', 'teacher', 'academicTerm', 'answers', 'subjective']);
        $answersByItem = $evaluation->answers->keyBy('item_id');
        $items = EvaluationItem::query()
            ->whereIn('id', $answersByItem->keys())
            ->orWhere('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.users.student-evaluation-detail', compact('user', 'evaluation', 'items', 'answersByItem'));
    }

    public function teacherEvaluations(Request $request, User $user): View
    {
        abort_unless($user->isTeacher(), 404);

        $terms = AcademicTerm::query()->orderByDesc('academic_year')->orderByDesc('semester')->get();
        $selectedTerm = $request->filled('term_id')
            ? $terms->firstWhere('id', (int) $request->input('term_id'))
            : AcademicTerm::active();

        $subjects = $this->summaryService->teacherSubjects($user->id, $selectedTerm?->id);

        return view('admin.users.teacher-evaluations', compact('user', 'terms', 'selectedTerm', 'subjects'));
    }

    public function teacherEvaluationSummary(Request $request, User $user, Subject $subject): View
    {
        abort_unless($user->isTeacher(), 404);

        $terms = AcademicTerm::query()->orderByDesc('academic_year')->orderByDesc('semester')->get();
        $selectedTerm = $request->filled('term_id')
            ? $terms->firstWhere('id', (int) $request->input('term_id'))
            : AcademicTerm::active();

        $summary = $this->summaryService->summarize($user->id, $subject->id, $selectedTerm?->id);

        return view('admin.users.teacher-evaluation-summary', compact('user', 'subject', 'terms', 'selectedTerm', 'summary'));
    }

    public function exportTeacherSummaryCsv(Request $request, User $user, Subject $subject): StreamedResponse
    {
        abort_unless($user->isTeacher(), 404);

        $selectedTerm = $request->filled('term_id')
            ? AcademicTerm::find((int) $request->input('term_id'))
            : AcademicTerm::active();

        $summary = $this->summaryService->summarize($user->id, $subject->id, $selectedTerm?->id);
        $filename = sprintf('admin-report-%s-%s-%s.csv', $user->first_pass_id, $subject->subject_code, now()->format('Ymd-His'));

        return response()->streamDownload(function () use ($user, $subject, $selectedTerm, $summary) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, ['รายงานสรุปผลการประเมินครูผู้สอน (Admin)', $selectedTerm?->name ?? 'ทุกภาคเรียน']);
            fputcsv($out, ['ครูผู้สอน', $user->full_name, 'รหัสประจำตัว', $user->first_pass_id]);
            fputcsv($out, ['รายวิชา', "{$subject->subject_code} {$subject->subject_name}"]);
            fputcsv($out, ['จำนวนผู้ประเมิน', $summary['total_evaluations'], 'คะแนนเฉลี่ยรวม', number_format($summary['overall_average'], 2)]);
            fputcsv($out, []);
            fputcsv($out, ['ลำดับ', 'ข้อคำถาม', 'น้อยที่สุด (1)', 'น้อย (2)', 'ปานกลาง (3)', 'มาก (4)', 'มากที่สุด (5)', 'ค่าเฉลี่ย']);

            foreach ($summary['questions'] as $idx => $q) {
                fputcsv($out, [
                    $idx + 1,
                    $q['question'],
                    $q['scores'][1],
                    $q['scores'][2],
                    $q['scores'][3],
                    $q['scores'][4],
                    $q['scores'][5],
                    number_format($q['average'], 2),
                ]);
            }

            fputcsv($out, []);
            fputcsv($out, ['ลำดับ', 'ข้อเสนอแนะจากนักเรียน']);
            foreach ($summary['comments'] as $idx => $c) {
                fputcsv($out, [$idx + 1, $c->content]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
