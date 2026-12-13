@extends('layouts.app')

@section('title', 'จัดการข้อคำถามแบบประเมิน')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 border-b border-[#E5E5E7] mb-6">
    <div>
        <p class="text-xs font-semibold text-[#FF67A4]">จัดการแบบประเมิน</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-[#111111]">ข้อคำถามแบบประเมินการสอน</h1>
    </div>

    <div class="flex items-center gap-2 flex-wrap">
        <a href="{{ route('admin.questions.create') }}"
           class="px-4 py-2.5 bg-[#FF67A4] text-white rounded-lg text-xs font-semibold hover:bg-[#E54B8B] transition-colors">
            + เพิ่มคำถามใหม่
        </a>
        <form id="bulk-delete-questions" method="POST" action="{{ route('admin.questions.bulk-destroy') }}"
              data-confirm="การลบคำถามจะลบคะแนนคำตอบที่เชื่อมโยงด้วย ยืนยันลบคำถามที่เลือกหรือไม่?">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-4 py-2.5 border border-[#DC2626] rounded-lg text-[#DC2626] text-xs font-semibold hover:bg-[#DC2626] hover:text-white cursor-pointer">
                ลบรายการที่เลือก
            </button>
        </form>
    </div>
</div>

<form method="GET" action="{{ route('admin.questions.index') }}" class="mb-6 flex flex-col sm:flex-row gap-2">
    <input type="text" name="keyword" value="{{ $keyword }}" placeholder="ค้นหาข้อความคำถาม..."
           class="flex-1 px-3.5 py-2.5 border border-[#E5E5E7] rounded-lg text-sm focus:outline-none focus:border-[#FF67A4] focus:ring-2 focus:ring-[#FF67A4]/20">
    <button type="submit" class="px-5 py-2.5 bg-[#111111] text-white rounded-lg text-xs font-semibold hover:bg-[#FF67A4] cursor-pointer">
        ค้นหา
    </button>
    @if ($keyword !== '')
        <a href="{{ route('admin.questions.index') }}" class="px-4 py-2.5 border border-[#E5E5E7] rounded-lg text-xs font-medium text-[#111111] inline-flex items-center justify-center">
            ล้างตัวกรอง
        </a>
    @endif
</form>

<p class="mb-3 text-xs text-[#52525B]">เคล็ดลับ: แนะนำให้ใช้ปุ่ม "ซ่อน" แทนการ "ลบ" หากเคยมีนักเรียนตอบคำถามนั้นแล้ว เพื่อรักษาประวัติผลประเมิน</p>

<div class="border border-[#E5E5E7] bg-white rounded-xl shadow-2xs overflow-x-auto">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="border-b border-[#E5E5E7] bg-[#F7F7F8] text-xs font-semibold text-[#52525B]">
                <th class="py-3.5 px-4 w-12 text-center">
                    <input type="checkbox" data-select-all=".question-cb" aria-label="เลือกทั้งหมด">
                </th>
                <th class="py-3.5 px-4 w-20">ลำดับ</th>
                <th class="py-3.5 px-4">รายละเอียดคำถาม</th>
                <th class="py-3.5 px-4 text-center w-28">สถานะ</th>
                <th class="py-3.5 px-5 text-right w-56">จัดการ</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#E5E5E7] text-sm">
            @forelse ($questions as $question)
                <tr class="hover:bg-[#F7F7F8]">
                    <td class="py-3.5 px-4 text-center">
                        <input type="checkbox" class="question-cb" name="delete_ids[]" value="{{ $question->id }}" form="bulk-delete-questions">
                    </td>
                    <td class="py-3.5 px-4 font-bold text-[#FF67A4] tabular-nums">
                        {{ str_pad((string) $question->sort_order, 2, '0', STR_PAD_LEFT) }}
                    </td>
                    <td class="py-3.5 px-4 text-[#111111]">{{ $question->question }}</td>
                    <td class="py-3.5 px-4 text-center">
                        @if ($question->is_active)
                            <span class="px-2.5 py-0.5 rounded-full bg-[#111111] text-white rounded-lg text-xs font-medium">ใช้งาน</span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full border border-[#E5E5E7] text-xs text-[#52525B]">ซ่อน</span>
                        @endif
                    </td>
                    <td class="py-3.5 px-5 text-right">
                        <div class="inline-flex items-center gap-2">
                            <form method="POST" action="{{ route('admin.questions.toggle', $question) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3 py-1 border border-[#E5E5E7] rounded-lg text-xs font-medium text-[#111111] hover:border-[#111111] cursor-pointer">
                                    {{ $question->is_active ? 'ซ่อน' : 'เปิดใช้' }}
                                </button>
                            </form>
                            <a href="{{ route('admin.questions.edit', $question) }}"
                               class="px-3 py-1 border border-[#E5E5E7] rounded-lg text-xs font-medium text-[#111111] hover:border-[#111111]">
                                แก้ไข
                            </a>
                            <form method="POST" action="{{ route('admin.questions.destroy', $question) }}"
                                  data-confirm="ต้องการลบคำถามนี้ใช่หรือไม่?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1 border border-[#DC2626] rounded-lg text-xs font-medium text-[#DC2626] hover:bg-[#DC2626] hover:text-white cursor-pointer">
                                    ลบ
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="py-10 px-6 text-center text-sm text-[#52525B]">ยังไม่มีข้อคำถามในระบบ</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $questions->links() }}
</div>
@endsection
