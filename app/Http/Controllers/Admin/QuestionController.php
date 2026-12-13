<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EvaluationItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuestionController extends Controller
{
    public function index(Request $request): View
    {
        $keyword = trim((string) $request->input('keyword', ''));

        $questions = EvaluationItem::query()
            ->when($keyword !== '', fn ($q) => $q->where('question', 'like', "%{$keyword}%"))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.questions.index', compact('questions', 'keyword'));
    }

    public function create(): View
    {
        $nextOrder = ((int) EvaluationItem::max('sort_order')) + 1;

        return view('admin.questions.create', compact('nextOrder'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'question.required' => 'กรุณากรอกรายละเอียดคำถาม',
        ]);

        $text = trim($validated['question']);
        if (EvaluationItem::where('question', $text)->exists()) {
            return back()->withErrors(['question' => 'คำถามนี้มีอยู่ในระบบแล้ว'])->withInput();
        }

        EvaluationItem::create([
            'question' => $text,
            'sort_order' => (int) ($validated['sort_order'] ?? (((int) EvaluationItem::max('sort_order')) + 1)),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.questions.index')->with('success', 'เพิ่มคำถามใหม่เรียบร้อยแล้ว');
    }

    public function edit(EvaluationItem $question): View
    {
        return view('admin.questions.edit', compact('question'));
    }

    public function update(Request $request, EvaluationItem $question): RedirectResponse
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'question.required' => 'กรุณากรอกรายละเอียดคำถาม',
        ]);

        $question->update([
            'question' => trim($validated['question']),
            'sort_order' => (int) ($validated['sort_order'] ?? $question->sort_order),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.questions.index')->with('success', 'แก้ไขคำถามสำเร็จ');
    }

    public function toggleActive(EvaluationItem $question): RedirectResponse
    {
        $question->update(['is_active' => ! $question->is_active]);

        return redirect()->route('admin.questions.index')
            ->with('success', $question->is_active ? 'เปิดใช้งานคำถามแล้ว' : 'ซ่อนคำถามชั่วคราวแล้ว');
    }

    public function destroy(EvaluationItem $question): RedirectResponse
    {
        $question->delete();

        return redirect()->route('admin.questions.index')->with('success', 'ลบคำถามเรียบร้อยแล้ว');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'delete_ids' => ['required', 'array', 'min:1'],
            'delete_ids.*' => ['integer', 'exists:evaluation_items,id'],
        ], [
            'delete_ids.required' => 'กรุณาเลือกคำถามที่ต้องการลบ',
        ]);

        EvaluationItem::whereIn('id', $validated['delete_ids'])->delete();

        return redirect()->route('admin.questions.index')->with('success', 'ลบคำถามที่เลือกทั้งหมดเรียบร้อยแล้ว');
    }
}
