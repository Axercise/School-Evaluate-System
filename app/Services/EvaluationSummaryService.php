<?php

namespace App\Services;

use App\Models\Evaluation;
use App\Models\EvaluationAnswer;
use App\Models\EvaluationSubjective;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class EvaluationSummaryService
{
    /**
     * Strict ONLY_FULL_GROUP_BY compliant subject list for a teacher in a given term.
     */
    public function teacherSubjects(int $teacherId, ?int $termId = null): Collection
    {
        $query = Evaluation::query()
            ->join('subjects', 'subjects.id', '=', 'evaluations.subject_id')
            ->leftJoin('evaluation_answers', 'evaluation_answers.evaluation_id', '=', 'evaluations.id')
            ->where('evaluations.teacher_id', $teacherId);

        if ($termId) {
            $query->where('evaluations.academic_term_id', $termId);
        }

        return $query
            ->select([
                'subjects.id',
                'subjects.subject_code',
                'subjects.subject_name',
                DB::raw('COUNT(DISTINCT evaluations.id) as total_evaluations'),
                DB::raw('ROUND(AVG(evaluation_answers.score), 2) as average_score'),
            ])
            ->groupBy('subjects.id', 'subjects.subject_code', 'subjects.subject_name')
            ->orderBy('subjects.subject_code')
            ->get();
    }

    /**
     * Strict ONLY_FULL_GROUP_BY compliant score breakdown & comments for a teacher + subject.
     *
     * @return array{questions: array<int, array<string, mixed>>, comments: Collection, total_evaluations: int, overall_average: float}
     */
    public function summarize(int $teacherId, int $subjectId, ?int $termId = null): array
    {
        $evalQuery = Evaluation::query()
            ->where('teacher_id', $teacherId)
            ->where('subject_id', $subjectId);

        if ($termId) {
            $evalQuery->where('academic_term_id', $termId);
        }

        $totalEvaluations = (clone $evalQuery)->count();

        $rows = EvaluationAnswer::query()
            ->join('evaluations', 'evaluations.id', '=', 'evaluation_answers.evaluation_id')
            ->join('evaluation_items', 'evaluation_items.id', '=', 'evaluation_answers.item_id')
            ->where('evaluations.teacher_id', $teacherId)
            ->where('evaluations.subject_id', $subjectId)
            ->when($termId, fn ($q) => $q->where('evaluations.academic_term_id', $termId))
            ->select([
                'evaluation_items.id as item_id',
                'evaluation_items.sort_order',
                'evaluation_items.question',
                'evaluation_answers.score',
                DB::raw('COUNT(evaluation_answers.id) as total_responses'),
            ])
            ->groupBy(
                'evaluation_items.id',
                'evaluation_items.sort_order',
                'evaluation_items.question',
                'evaluation_answers.score'
            )
            ->orderBy('evaluation_items.sort_order')
            ->orderBy('evaluation_items.id')
            ->orderBy('evaluation_answers.score')
            ->get();

        $questions = [];
        foreach ($rows as $row) {
            $id = (int) $row->item_id;
            if (! isset($questions[$id])) {
                $questions[$id] = [
                    'item_id' => $id,
                    'question' => $row->question,
                    'scores' => [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0],
                    'responses' => 0,
                    'average' => 0.0,
                ];
            }
            $score = (int) $row->score;
            if ($score >= 1 && $score <= 5) {
                $questions[$id]['scores'][$score] = (int) $row->total_responses;
            }
        }

        $sumAverages = 0.0;
        foreach ($questions as &$q) {
            $total = array_sum($q['scores']);
            $weighted = 0;
            for ($s = 1; $s <= 5; $s++) {
                $weighted += $s * $q['scores'][$s];
            }
            $q['responses'] = $total;
            $q['average'] = $total > 0 ? round($weighted / $total, 2) : 0.0;
            $sumAverages += $q['average'];
        }
        unset($q);

        $overallAverage = count($questions) > 0
            ? round($sumAverages / count($questions), 2)
            : 0.0;

        $comments = EvaluationSubjective::query()
            ->join('evaluations', 'evaluations.id', '=', 'evaluation_subjectives.evaluation_id')
            ->where('evaluations.teacher_id', $teacherId)
            ->where('evaluations.subject_id', $subjectId)
            ->when($termId, fn ($q) => $q->where('evaluations.academic_term_id', $termId))
            ->orderByDesc('evaluation_subjectives.id')
            ->select([
                'evaluation_subjectives.id',
                'evaluation_subjectives.content',
                'evaluation_subjectives.created_at',
            ])
            ->get();

        return [
            'questions' => array_values($questions),
            'comments' => $comments,
            'total_evaluations' => $totalEvaluations,
            'overall_average' => $overallAverage,
        ];
    }
}
