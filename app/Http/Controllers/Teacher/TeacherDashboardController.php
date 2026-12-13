<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\AcademicTerm;
use App\Models\Subject;
use App\Services\EvaluationSummaryService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TeacherDashboardController extends Controller
{
    public function __construct(private readonly EvaluationSummaryService $summaryService) {}

    public function index(Request $request): View
    {
        $teacher = $request->user();
        $terms = AcademicTerm::query()->orderByDesc('academic_year')->orderByDesc('semester')->get();
        $selectedTerm = $request->filled('term_id')
            ? $terms->firstWhere('id', (int) $request->input('term_id'))
            : AcademicTerm::active();

        $subjects = $this->summaryService->teacherSubjects($teacher->id, $selectedTerm?->id);

        return view('teacher.dashboard', [
            'teacher' => $teacher,
            'terms' => $terms,
            'selectedTerm' => $selectedTerm,
            'subjects' => $subjects,
        ]);
    }

    public function show(Request $request, Subject $subject): View
    {
        // Security: ALWAYS scope to Auth::id() — prevents teacher IDOR
        $teacher = $request->user();
        $terms = AcademicTerm::query()->orderByDesc('academic_year')->orderByDesc('semester')->get();
        $selectedTerm = $request->filled('term_id')
            ? $terms->firstWhere('id', (int) $request->input('term_id'))
            : AcademicTerm::active();

        $summary = $this->summaryService->summarize($teacher->id, $subject->id, $selectedTerm?->id);

        return view('teacher.summary', [
            'teacher' => $teacher,
            'subject' => $subject,
            'terms' => $terms,
            'selectedTerm' => $selectedTerm,
            'summary' => $summary,
        ]);
    }

    public function exportCsv(Request $request, Subject $subject): StreamedResponse
    {
        $teacher = $request->user();
        $selectedTerm = $request->filled('term_id')
            ? AcademicTerm::find((int) $request->input('term_id'))
            : AcademicTerm::active();

        $summary = $this->summaryService->summarize($teacher->id, $subject->id, $selectedTerm?->id);
        $filename = sprintf('evaluation-%s-%s.csv', $subject->subject_code, now()->format('Ymd-His'));

        return response()->streamDownload(function () use ($teacher, $subject, $selectedTerm, $summary) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM for Microsoft Excel Thai support
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, ['รายงานสรุปผลการประเมินครูผู้สอน', $selectedTerm?->name ?? 'ทุกภาคเรียน']);
            fputcsv($out, ['ครูผู้สอน', $teacher->full_name]);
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
