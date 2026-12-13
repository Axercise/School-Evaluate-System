<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\AcademicTerm;
use App\Models\Evaluation;
use App\Models\EvaluationAnswer;
use App\Models\EvaluationItem;
use App\Models\EvaluationSubjective;
use App\Models\StudentSubject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StudentEvaluationController extends Controller
{
    public function index(Request $request): View
    {
        $student = $request->user();
        $activeTerm = AcademicTerm::active();

        $assignments = collect();
        $evaluatedKeys = collect();

        if ($activeTerm && $student->class) {
            $assignments = StudentSubject::query()
                ->with(['subject', 'teacher'])
                ->where('academic_term_id', $activeTerm->id)
                ->where('class', $student->class)
                ->orderBy('id')
                ->get();

            $evaluatedKeys = Evaluation::query()
                ->where('academic_term_id', $activeTerm->id)
                ->where('student_id', $student->id)
                ->get(['teacher_id', 'subject_id'])
                ->map(fn (Evaluation $e) => $e->teacher_id.':'.$e->subject_id)
                ->flip();
        }

        $totalSubjects = $assignments->count();
        $completedCount = $assignments->filter(
            fn (StudentSubject $a) => $evaluatedKeys->has($a->teacher_id.':'.$a->subject_id)
        )->count();
        $remainingCount = max(0, $totalSubjects - $completedCount);

        return view('student.dashboard', [
            'student' => $student,
            'activeTerm' => $activeTerm,
            'assignments' => $assignments,
            'evaluatedKeys' => $evaluatedKeys,
            'totalSubjects' => $totalSubjects,
            'completedCount' => $completedCount,
            'remainingCount' => $remainingCount,
        ]);
    }

    public function create(Request $request, StudentSubject $assignment): View|RedirectResponse
    {
        $student = $request->user();
        $activeTerm = AcademicTerm::active();

        if (! $activeTerm || ! $activeTerm->evaluation_open) {
            return redirect()->route('student.dashboard')
                ->with('error', 'ขณะนี้ปิดรับการประเมินแล้ว');
        }

        if ($assignment->academic_term_id !== $activeTerm->id || $assignment->class !== $student->class) {
            abort(403, 'รายวิชานี้ไม่ได้อยู่ในตารางเรียนห้องของคุณ');
        }

        $alreadyEvaluated = Evaluation::query()
            ->where('academic_term_id', $activeTerm->id)
            ->where('student_id', $student->id)
            ->where('teacher_id', $assignment->teacher_id)
            ->where('subject_id', $assignment->subject_id)
            ->exists();

        if ($alreadyEvaluated) {
            return redirect()->route('student.dashboard')
                ->with('error', 'คุณได้ประเมินรายวิชานี้เรียบร้อยแล้ว');
        }

        $assignment->load(['subject', 'teacher']);
        $items = EvaluationItem::active()->get();

        return view('student.evaluate', [
            'student' => $student,
            'activeTerm' => $activeTerm,
            'assignment' => $assignment,
            'items' => $items,
        ]);
    }

    public function store(Request $request, StudentSubject $assignment): RedirectResponse
    {
        $student = $request->user();
        $activeTerm = AcademicTerm::active();

        if (! $activeTerm || ! $activeTerm->evaluation_open) {
            return redirect()->route('student.dashboard')
                ->with('error', 'ขณะนี้ปิดรับการประเมินแล้ว');
        }

        if ($assignment->academic_term_id !== $activeTerm->id || $assignment->class !== $student->class) {
            abort(403, 'รายวิชานี้ไม่ได้อยู่ในตารางเรียนห้องของคุณ');
        }

        $alreadyEvaluated = Evaluation::query()
            ->where('academic_term_id', $activeTerm->id)
            ->where('student_id', $student->id)
            ->where('teacher_id', $assignment->teacher_id)
            ->where('subject_id', $assignment->subject_id)
            ->exists();

        if ($alreadyEvaluated) {
            return redirect()->route('student.dashboard')
                ->with('error', 'คุณได้ประเมินรายวิชานี้เรียบร้อยแล้ว');
        }

        $items = EvaluationItem::active()->get();
        if ($items->isEmpty()) {
            return redirect()->route('student.dashboard')
                ->with('error', 'ยังไม่มีข้อคำถามสำหรับประเมินในระบบ');
        }

        $rules = [
            'content' => ['required', 'string', 'max:2000'],
            'scores' => ['required', 'array'],
        ];
        foreach ($items as $item) {
            $rules["scores.{$item->id}"] = ['required', 'integer', 'between:1,5'];
        }

        $validated = $request->validate($rules, [
            'scores.required' => 'กรุณาให้คะแนนครบทุกข้อคำถาม',
            'scores.*.required' => 'กรุณาให้คะแนนครบทุกข้อคำถาม',
            'scores.*.between' => 'คะแนนต้องอยู่ระหว่าง 1 ถึง 5',
            'content.required' => 'กรุณากรอกข้อเสนอแนะเพิ่มเติม',
        ]);

        DB::transaction(function () use ($activeTerm, $student, $assignment, $items, $validated) {
            $evaluation = Evaluation::create([
                'academic_term_id' => $activeTerm->id,
                'student_id' => $student->id,
                'teacher_id' => $assignment->teacher_id,
                'subject_id' => $assignment->subject_id,
            ]);

            foreach ($items as $item) {
                EvaluationAnswer::create([
                    'evaluation_id' => $evaluation->id,
                    'item_id' => $item->id,
                    'score' => (int) $validated['scores'][$item->id],
                ]);
            }

            EvaluationSubjective::create([
                'evaluation_id' => $evaluation->id,
                'content' => trim($validated['content']),
            ]);
        });

        return redirect()
            ->route('student.dashboard')
            ->with('success', 'บันทึกผลการประเมินเรียบร้อยแล้ว');
    }
}
