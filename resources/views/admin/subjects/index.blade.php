@extends('layouts.app')

@section('title', 'จัดการรายวิชา')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 border-b border-[#E5E5E7] mb-6">
    <div>
        <p class="text-xs font-semibold text-[#FF67A4]">จัดการข้อมูลหลัก</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-[#111111]">รายวิชาทั้งหมด</h1>
    </div>

    <div class="flex items-center gap-2 flex-wrap">
        <a href="{{ route('admin.subjects.create') }}"
           class="px-4 py-2.5 bg-[#FF67A4] text-white rounded-lg text-xs font-semibold hover:bg-[#E54B8B] transition-colors">
            + เพิ่มรายวิชาใหม่
        </a>
        <form id="bulk-delete-subjects" method="POST" action="{{ route('admin.subjects.bulk-destroy') }}"
              data-confirm="การลบรายวิชาจะลบตารางสอนและผลประเมินที่เชื่อมโยงด้วย ยืนยันลบรายการที่เลือกหรือไม่?">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-4 py-2.5 border border-[#DC2626] rounded-lg text-[#DC2626] text-xs font-semibold hover:bg-[#DC2626] hover:text-white transition-colors cursor-pointer">
                ลบรายการที่เลือก
            </button>
        </form>
    </div>
</div>

{{-- Search Bar --}}
<form method="GET" action="{{ route('admin.subjects.index') }}" class="mb-6 flex flex-col sm:flex-row gap-2">
    <input type="text" name="keyword" value="{{ $keyword }}" placeholder="ค้นหาด้วยรหัสวิชาหรือชื่อรายวิชา..."
           class="flex-1 px-3.5 py-2.5 border border-[#E5E5E7] rounded-lg text-sm focus:outline-none focus:border-[#FF67A4] focus:ring-2 focus:ring-[#FF67A4]/20">
    <button type="submit" class="px-5 py-2.5 bg-[#111111] text-white rounded-lg text-xs font-semibold hover:bg-[#FF67A4] cursor-pointer">
        ค้นหา
    </button>
    @if ($keyword !== '')
        <a href="{{ route('admin.subjects.index') }}" class="px-4 py-2.5 border border-[#E5E5E7] rounded-lg text-xs font-medium text-[#111111] inline-flex items-center justify-center">
            ล้างตัวกรอง
        </a>
    @endif
</form>

<p class="mb-3 text-xs text-[#52525B]">หมายเหตุ: การลบรายวิชาจะลบตารางสอนและผลการประเมินที่เชื่อมโยงกับรายวิชานี้ด้วย</p>

<div class="border border-[#E5E5E7] bg-white rounded-xl shadow-2xs overflow-x-auto">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="border-b border-[#E5E5E7] bg-[#F7F7F8] text-xs font-semibold text-[#52525B]">
                <th class="py-3.5 px-4 w-12 text-center">
                    <input type="checkbox" data-select-all=".subject-cb" aria-label="เลือกทั้งหมด">
                </th>
                <th class="py-3.5 px-4 w-20">ลำดับ</th>
                <th class="py-3.5 px-4 w-36">รหัสวิชา</th>
                <th class="py-3.5 px-4">ชื่อรายวิชา</th>
                <th class="py-3.5 px-5 text-right w-40">จัดการ</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#E5E5E7] text-sm">
            @forelse ($subjects as $idx => $subject)
                <tr class="hover:bg-[#F7F7F8]">
                    <td class="py-3.5 px-4 text-center">
                        <input type="checkbox" class="subject-cb" name="delete_ids[]" value="{{ $subject->id }}" form="bulk-delete-subjects">
                    </td>
                    <td class="py-3.5 px-4 text-xs font-semibold text-[#52525B] tabular-nums">
                        {{ $subjects->firstItem() + $idx }}
                    </td>
                    <td class="py-3.5 px-4 font-bold text-[#111111] tabular-nums">{{ $subject->subject_code }}</td>
                    <td class="py-3.5 px-4 text-[#111111]">{{ $subject->subject_name }}</td>
                    <td class="py-3.5 px-5 text-right">
                        <div class="inline-flex items-center gap-2">
                            <a href="{{ route('admin.subjects.edit', $subject) }}"
                               class="px-3 py-1 border border-[#E5E5E7] rounded-lg text-xs font-medium text-[#111111] hover:border-[#111111]">
                                แก้ไข
                            </a>
                            <form method="POST" action="{{ route('admin.subjects.destroy', $subject) }}"
                                  data-confirm="ต้องการลบรายวิชา {{ $subject->subject_code }} {{ $subject->subject_name }} ใช่หรือไม่?">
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
                    <td colspan="5" class="py-10 px-6 text-center text-sm text-[#52525B]">ไม่พบรายวิชาในระบบ</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $subjects->links() }}
</div>
@endsection
