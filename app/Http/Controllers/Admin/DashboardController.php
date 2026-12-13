<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicTerm;
use App\Models\Evaluation;
use App\Models\EvaluationAnswer;
use App\Models\EvaluationItem;
use App\Models\StudentSubject;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $terms = AcademicTerm::query()
            ->orderByDesc('academic_year')
            ->orderByDesc('semester')
            ->get();

        $selectedTerm = $request->filled('term_id')
            ? $terms->firstWhere('id', (int) $request->input('term_id'))
            : AcademicTerm::active();

        $studentCount = User::where('role', 'student')->count();
        $teacherCount = User::where('role', 'teacher')->count();
        $subjectCount = Subject::count();
        $activeQuestionCount = EvaluationItem::where('is_active', true)->count();

        $submittedEvaluations = 0;
        $expectedEvaluations = 0;
        $overallAverage = 0.0;
        $classStats = collect();

        if ($selectedTerm) {
            $submittedEvaluations = Evaluation::where('academic_term_id', $selectedTerm->id)->count();

            $overallAverage = (float) (EvaluationAnswer::query()
                ->join('evaluations', 'evaluations.id', '=', 'evaluation_answers.evaluation_id')
                ->where('evaluations.academic_term_id', $selectedTerm->id)
                ->avg('evaluation_answers.score') ?? 0);

            $studentsByClass = User::query()
                ->where('role', 'student')
                ->whereNotNull('class')
                ->where('class', '!=', '')
                ->select('class', DB::raw('COUNT(*) as student_count'))
                ->groupBy('class')
                ->pluck('student_count', 'class');

            $subjectsByClass = StudentSubject::query()
                ->where('academic_term_id', $selectedTerm->id)
                ->select('class', DB::raw('COUNT(*) as subject_count'))
                ->groupBy('class')
                ->pluck('subject_count', 'class');

            $submittedByClass = Evaluation::query()
                ->join('users', 'users.id', '=', 'evaluations.student_id')
                ->where('evaluations.academic_term_id', $selectedTerm->id)
                ->select('users.class', DB::raw('COUNT(evaluations.id) as submitted_count'))
                ->groupBy('users.class')
                ->pluck('submitted_count', 'class');

            $allClasses = $studentsByClass->keys()->merge($subjectsByClass->keys())->unique()->sort()->values();

            $classStats = $allClasses->map(function (string $class) use ($studentsByClass, $subjectsByClass, $submittedByClass) {
                $students = (int) ($studentsByClass[$class] ?? 0);
                $subjects = (int) ($subjectsByClass[$class] ?? 0);
                $expected = $students * $subjects;
                $submitted = (int) ($submittedByClass[$class] ?? 0);
                $percent = $expected > 0 ? min(100, (int) round(($submitted / $expected) * 100)) : 0;

                return [
                    'class' => $class,
                    'students' => $students,
                    'subjects' => $subjects,
                    'expected' => $expected,
                    'submitted' => $submitted,
                    'percent' => $percent,
                ];
            })->filter(fn (array $row) => $row['expected'] > 0)->values();

            $expectedEvaluations = (int) $classStats->sum('expected');
        }

        $completionRate = $expectedEvaluations > 0
            ? min(100, round(($submittedEvaluations / $expectedEvaluations) * 100, 1))
            : 0.0;

        return view('admin.dashboard', [
            'terms' => $terms,
            'selectedTerm' => $selectedTerm,
            'studentCount' => $studentCount,
            'teacherCount' => $teacherCount,
            'subjectCount' => $subjectCount,
            'activeQuestionCount' => $activeQuestionCount,
            'submittedEvaluations' => $submittedEvaluations,
            'expectedEvaluations' => $expectedEvaluations,
            'completionRate' => $completionRate,
            'overallAverage' => round($overallAverage, 2),
            'classStats' => $classStats,
        ]);
    }
}
