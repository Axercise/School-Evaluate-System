<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicTerm;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TermController extends Controller
{
    public function index(): View
    {
        $terms = AcademicTerm::query()
            ->withCount(['studentSubjects', 'evaluations'])
            ->orderByDesc('academic_year')
            ->orderByDesc('semester')
            ->get();

        return view('admin.terms.index', compact('terms'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'academic_year' => ['required', 'integer', 'between:2500,2700'],
            'semester' => [
                'required',
                'integer',
                'in:1,2',
                Rule::unique('academic_terms')->where(fn ($q) => $q->where('academic_year', $request->input('academic_year'))),
            ],
            'name' => ['nullable', 'string', 'max:100'],
        ], [
            'academic_year.required' => 'กรุณากรอกปีการศึกษา (พ.ศ.)',
            'semester.unique' => 'ภาคเรียนและปีการศึกษานี้มีอยู่ในระบบแล้ว',
        ]);

        $name = trim((string) ($validated['name'] ?? ''));
        if ($name === '') {
            $name = "ภาคเรียนที่ {$validated['semester']}/{$validated['academic_year']}";
        }

        $isFirst = AcademicTerm::count() === 0;

        AcademicTerm::create([
            'academic_year' => (int) $validated['academic_year'],
            'semester' => (int) $validated['semester'],
            'name' => $name,
            'is_active' => $isFirst,
            'evaluation_open' => true,
        ]);

        return redirect()->route('admin.terms.index')->with('success', "เพิ่ม {$name} เรียบร้อยแล้ว");
    }

    public function activate(AcademicTerm $term): RedirectResponse
    {
        DB::transaction(function () use ($term) {
            AcademicTerm::query()->update(['is_active' => false]);
            $term->update(['is_active' => true]);
        });

        return redirect()->route('admin.terms.index')->with('success', "ตั้งค่า {$term->name} เป็นภาคเรียนปัจจุบันแล้ว");
    }

    public function toggleOpen(AcademicTerm $term): RedirectResponse
    {
        $term->update(['evaluation_open' => ! $term->evaluation_open]);

        $status = $term->evaluation_open ? 'เปิดรับการประเมิน' : 'ปิดรับการประเมิน';

        return redirect()->route('admin.terms.index')->with('success', "{$term->name}: {$status}เรียบร้อยแล้ว");
    }

    public function destroy(AcademicTerm $term): RedirectResponse
    {
        if ($term->is_active) {
            return redirect()->route('admin.terms.index')
                ->with('error', 'ไม่สามารถลบภาคเรียนที่ใช้งานอยู่ได้ กรุณาเปลี่ยนภาคเรียนปัจจุบันก่อน');
        }

        $term->delete();

        return redirect()->route('admin.terms.index')->with('success', 'ลบภาคเรียนเรียบร้อยแล้ว');
    }
}
