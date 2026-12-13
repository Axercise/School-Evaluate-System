<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicTerm;
use App\Models\StudentSubject;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AssignmentController extends Controller
{
    public function index(Request $request): View
    {
        $terms = AcademicTerm::query()->orderByDesc('academic_year')->orderByDesc('semester')->get();
        $selectedTerm = $request->filled('term_id')
            ? $terms->firstWhere('id', (int) $request->input('term_id'))
            : AcademicTerm::active();

        $gradeFilter = trim((string) $request->input('grade', ''));
        $onlyAssigned = $request->boolean('only_assigned');

        // Single eager-loaded query instead of legacy 51 N+1 queries
        $grouped = $selectedTerm
            ? StudentSubject::query()
                ->with(['subject', 'teacher'])
                ->where('academic_term_id', $selectedTerm->id)
                ->orderBy('class')
                ->orderBy('id')
                ->get()
                ->groupBy('class')
            : collect();

        $classes = collect(User::schoolClasses())
            ->when($gradeFilter !== '', fn ($c) => $c->filter(fn (string $room) => str_starts_with($room, $gradeFilter.'/')))
            ->when($onlyAssigned, fn ($c) => $c->filter(fn (string $room) => $grouped->has($room)))
            ->values();

        return view('admin.assignments.index', [
            'terms' => $terms,
            'selectedTerm' => $selectedTerm,
            'classes' => $classes,
            'grouped' => $grouped,
            'gradeFilter' => $gradeFilter,
            'onlyAssigned' => $onlyAssigned,
        ]);
    }

    public function create(Request $request): View
    {
        $terms = AcademicTerm::query()->orderByDesc('academic_year')->orderByDesc('semester')->get();
        $selectedTerm = $request->filled('term_id')
            ? $terms->firstWhere('id', (int) $request->input('term_id'))
            : AcademicTerm::active();

        $selectedClass = (string) $request->input('class', '4/1');
        $classes = User::schoolClasses();
        $subjects = Subject::query()->orderBy('subject_code')->get();
        $teachers = User::query()->where('role', 'teacher')->orderBy('firstname')->get();

        return view('admin.assignments.create', compact(
            'terms',
            'selectedTerm',
            'selectedClass',
            'classes',
            'subjects',
            'teachers'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'academic_term_id' => ['required', 'integer', 'exists:academic_terms,id'],
            'class' => ['required', 'string', Rule::in(User::schoolClasses())],
            'subject_id' => ['required', 'integer', 'exists:subjects,id'],
            'teacher_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where('role', 'teacher'),
            ],
        ], [
            'subject_id.required' => 'กรุณาเลือกรายวิชา',
            'teacher_id.required' => 'กรุณาเลือกครูผู้สอน',
        ]);

        $exists = StudentSubject::query()
            ->where('academic_term_id', $validated['academic_term_id'])
            ->where('class', $validated['class'])
            ->where('subject_id', $validated['subject_id'])
            ->where('teacher_id', $validated['teacher_id'])
            ->exists();

        if ($exists) {
            return back()->withErrors(['subject_id' => 'รายวิชาและครูผู้สอนนี้ถูกกำหนดในห้องเรียนนี้แล้ว'])->withInput();
        }

        StudentSubject::create($validated);

        return redirect()
            ->route('admin.assignments.index', ['term_id' => $validated['academic_term_id'], 'grade' => explode('/', $validated['class'])[0]])
            ->with('success', "เพิ่มรายวิชาในห้อง ม.{$validated['class']} เรียบร้อยแล้ว");
    }

    public function edit(StudentSubject $assignment): View
    {
        $assignment->load('academicTerm');
        $classes = User::schoolClasses();
        $subjects = Subject::query()->orderBy('subject_code')->get();
        $teachers = User::query()->where('role', 'teacher')->orderBy('firstname')->get();

        return view('admin.assignments.edit', compact('assignment', 'classes', 'subjects', 'teachers'));
    }

    public function update(Request $request, StudentSubject $assignment): RedirectResponse
    {
        $validated = $request->validate([
            'class' => ['required', 'string', Rule::in(User::schoolClasses())],
            'subject_id' => ['required', 'integer', 'exists:subjects,id'],
            'teacher_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where('role', 'teacher'),
            ],
        ]);

        $duplicate = StudentSubject::query()
            ->where('academic_term_id', $assignment->academic_term_id)
            ->where('class', $validated['class'])
            ->where('subject_id', $validated['subject_id'])
            ->where('teacher_id', $validated['teacher_id'])
            ->where('id', '!=', $assignment->id)
            ->exists();

        if ($duplicate) {
            return back()->withErrors(['subject_id' => 'รายวิชาและครูผู้สอนนี้มีอยู่ในห้องเรียนนี้แล้ว'])->withInput();
        }

        $assignment->update($validated);

        return redirect()
            ->route('admin.assignments.index', ['term_id' => $assignment->academic_term_id, 'grade' => explode('/', $validated['class'])[0]])
            ->with('success', 'อัปเดตตารางเรียนเรียบร้อยแล้ว');
    }

    public function destroy(StudentSubject $assignment): RedirectResponse
    {
        $termId = $assignment->academic_term_id;
        $grade = explode('/', $assignment->class)[0];
        $assignment->delete();

        return redirect()
            ->route('admin.assignments.index', ['term_id' => $termId, 'grade' => $grade])
            ->with('success', 'ลบรายวิชาออกจากห้องเรียนเรียบร้อยแล้ว');
    }
}
