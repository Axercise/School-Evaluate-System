@extends('layouts.app')

@section('title', 'จัดตารางสอนรายห้อง')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 border-b border-[#E5E5E7] mb-6">
    <div>
        <p class="text-xs font-semibold text-[#FF67A4]">จัดการตารางเรียน</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-[#111111]">รายวิชาและครูผู้สอนในแต่ละห้องเรียน</h1>
    </div>

    <a href="{{ route('admin.assignments.create', ['term_id' => $selectedTerm?->id]) }}"
       class="px-4 py-2.5 bg-[#FF67A4] text-white rounded-lg text-xs font-semibold hover:bg-[#E54B8B] transition-colors">
        + เพิ่มรายวิชาในห้องเรียน
    </a>
</div>

{{-- Filter Bar --}}
<form method="GET" action="{{ route('admin.assignments.index') }}" class="mb-6 border border-[#E5E5E7] bg-[#F7F7F8] rounded-xl p-4 flex flex-wrap items-center gap-3">
    <select name="term_id" class="px-3 py-2 border border-[#E5E5E7] rounded-lg bg-white text-sm text-[#111111]">
        @foreach ($terms as $term)
            <option value="{{ $term->id }}" {{ $selectedTerm?->id === $term->id ? 'selected' : '' }}>
                {{ $term->name }}{{ $term->is_active ? ' (ปัจจุบัน)' : '' }}
            </option>
        @endforeach
    </select>

    <select name="grade" class="px-3 py-2 border border-[#E5E5E7] rounded-lg bg-white text-sm text-[#111111]">
        <option value="">ทุกระดับชั้น (ม.1–ม.6)</option>
        @for ($g = 1; $g <= 6; $g++)
            <option value="{{ $g }}" {{ $gradeFilter === (string) $g ? 'selected' : '' }}>มัธยมศึกษาปีที่ {{ $g }}</option>
        @endfor
    </select>

    <label class="inline-flex items-center gap-2 text-xs font-medium text-[#111111] cursor-pointer px-2">
        <input type="checkbox" name="only_assigned" value="1" {{ $onlyAssigned ? 'checked' : '' }}>
        <span>เฉพาะห้องที่มีรายวิชาแล้ว</span>
    </label>

    <button type="submit" class="px-4 py-2 bg-[#111111] text-white rounded-lg text-xs font-semibold hover:bg-[#FF67A4] cursor-pointer">
        กรองข้อมูล
    </button>
</form>

{{-- Single-Click Accordion Class List --}}
<div class="border border-[#E5E5E7] divide-y divide-[#E5E5E7] bg-white rounded-xl overflow-hidden shadow-2xs">
    @forelse ($classes as $idx => $room)
        @php
            $roomAssignments = $grouped->get($room, collect());
            $panelId = 'room-panel-'.$idx;
            $expandedByDefault = $roomAssignments->isNotEmpty();
        @endphp
        <div>
            <div class="flex items-center justify-between px-5 py-3.5 hover:bg-[#F7F7F8] transition-colors">
                <button type="button"
                        data-accordion-toggle="{{ $panelId }}"
                        aria-expanded="{{ $expandedByDefault ? 'true' : 'false' }}"
                        class="flex items-center gap-4 text-left flex-1 cursor-pointer">
                    <span class="text-base font-bold text-[#111111] tabular-nums w-16">ม.{{ $room }}</span>
                    <span class="text-xs px-2.5 py-0.5 rounded-full border tabular-nums {{ $roomAssignments->isNotEmpty() ? 'border-[#111111] bg-[#111111] text-white rounded-lg' : 'border-[#E5E5E7] text-[#52525B]' }}">
                        {{ $roomAssignments->count() }} วิชา
                    </span>
                    <svg data-chevron class="w-4 h-4 text-[#52525B] transition-transform {{ $expandedByDefault ? 'rotate-180' : '' }}" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M5 7.5L10 12.5L15 7.5"/>
                    </svg>
                </button>

                <a href="{{ route('admin.assignments.create', ['class' => $room, 'term_id' => $selectedTerm?->id]) }}"
                   class="px-3 py-1.5 border border-[#111111] rounded-lg text-xs font-semibold text-[#111111] hover:bg-[#FF67A4] hover:border-[#FF67A4] hover:text-white transition-colors">
                    + เพิ่มวิชา
                </a>
            </div>

            <div id="{{ $panelId }}" class="{{ $expandedByDefault ? '' : 'hidden' }} border-t border-[#E5E5E7] bg-[#F7F7F8] px-5 py-4">
                @if ($roomAssignments->isEmpty())
                    <p class="text-xs text-[#52525B]">ยังไม่มีรายวิชาที่กำหนดไว้สำหรับห้อง ม.{{ $room }}</p>
                @else
                    <div class="bg-white border border-[#E5E5E7] overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr class="border-b border-[#E5E5E7] bg-[#F7F7F8] text-xs font-semibold text-[#52525B]">
                                    <th class="py-2.5 px-4 w-32">รหัสวิชา</th>
                                    <th class="py-2.5 px-4">ชื่อรายวิชา</th>
                                    <th class="py-2.5 px-4">ครูผู้สอน</th>
                                    <th class="py-2.5 px-4 text-right w-40">จัดการ</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E5E5E7]">
                                @foreach ($roomAssignments as $item)
                                    <tr>
                                        <td class="py-2.5 px-4 font-semibold tabular-nums">{{ $item->subject->subject_code }}</td>
                                        <td class="py-2.5 px-4">{{ $item->subject->subject_name }}</td>
                                        <td class="py-2.5 px-4 text-[#52525B]">{{ $item->teacher->full_name }}</td>
                                        <td class="py-2.5 px-4 text-right">
                                            <div class="inline-flex items-center gap-2">
                                                <a href="{{ route('admin.assignments.edit', $item) }}"
                                                   class="px-2.5 py-1 border border-[#E5E5E7] rounded-lg text-xs hover:border-[#111111]">
                                                    แก้ไข
                                                </a>
                                                <form method="POST" action="{{ route('admin.assignments.destroy', $item) }}"
                                                      data-confirm="ต้องการลบวิชา {{ $item->subject->subject_name }} ออกจากห้อง ม.{{ $room }} ใช่หรือไม่?">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="px-2.5 py-1 border border-[#DC2626] rounded-lg text-xs text-[#DC2626] hover:bg-[#DC2626] hover:text-white cursor-pointer">
                                                        ลบ
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    @empty
        <div class="p-10 text-center text-sm text-[#52525B]">ไม่พบห้องเรียนตามตัวกรองที่เลือก</div>
    @endforelse
</div>
@endsection
