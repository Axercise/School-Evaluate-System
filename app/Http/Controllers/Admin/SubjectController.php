<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SubjectController extends Controller
{
    public function index(Request $request): View
    {
        $keyword = trim((string) $request->input('keyword', ''));

        $subjects = Subject::query()
            ->when($keyword !== '', function ($q) use ($keyword) {
                $q->where('subject_name', 'like', "%{$keyword}%")
                    ->orWhere('subject_code', 'like', "%{$keyword}%");
            })
            ->orderBy('subject_code')
            ->paginate(15)
            ->withQueryString();

        return view('admin.subjects.index', compact('subjects', 'keyword'));
    }

    public function create(): View
    {
        return view('admin.subjects.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'subject_code' => ['required', 'string', 'max:50', 'unique:subjects,subject_code'],
            'subject_name' => ['required', 'string', 'max:255'],
        ], [
            'subject_code.required' => 'กรุณากรอกรหัสวิชา',
            'subject_code.unique' => 'รหัสวิชานี้มีอยู่ในระบบแล้ว',
            'subject_name.required' => 'กรุณากรอกชื่อวิชา',
        ]);

        Subject::create([
            'subject_code' => trim($validated['subject_code']),
            'subject_name' => trim($validated['subject_name']),
        ]);

        return redirect()->route('admin.subjects.index')->with('success', 'เพิ่มรายวิชาใหม่สำเร็จ');
    }

    public function edit(Subject $subject): View
    {
        return view('admin.subjects.edit', compact('subject'));
    }

    public function update(Request $request, Subject $subject): RedirectResponse
    {
        $validated = $request->validate([
            'subject_code' => ['required', 'string', 'max:50', Rule::unique('subjects', 'subject_code')->ignore($subject->id)],
            'subject_name' => ['required', 'string', 'max:255'],
        ], [
            'subject_code.required' => 'กรุณากรอกรหัสวิชา',
            'subject_code.unique' => 'รหัสวิชานี้ซ้ำกับรายวิชาอื่นในระบบ',
            'subject_name.required' => 'กรุณากรอกชื่อวิชา',
        ]);

        $subject->update([
            'subject_code' => trim($validated['subject_code']),
            'subject_name' => trim($validated['subject_name']),
        ]);

        return redirect()->route('admin.subjects.index')->with('success', 'แก้ไขข้อมูลรายวิชาสำเร็จ');
    }

    public function destroy(Subject $subject): RedirectResponse
    {
        $subject->delete();

        return redirect()->route('admin.subjects.index')->with('success', 'ลบรายวิชาเรียบร้อยแล้ว');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'delete_ids' => ['required', 'array', 'min:1'],
            'delete_ids.*' => ['integer', 'exists:subjects,id'],
        ], [
            'delete_ids.required' => 'กรุณาเลือกรายวิชาที่ต้องการลบ',
        ]);

        Subject::whereIn('id', $validated['delete_ids'])->delete();

        return redirect()->route('admin.subjects.index')->with('success', 'ลบรายวิชาที่เลือกเรียบร้อยแล้ว');
    }
}
