@extends('layouts.app')

@section('title', 'หน้าหลักครูผู้สอน')

@section('content')
<div class="app-card p-5 sm:p-8 lg:p-10 space-y-6 sm:space-y-8">
    {{-- Welcome Header with Teacher Illustration --}}
    <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center pb-6 border-b border-[#E5E5E7]">
        <div class="md:col-span-8 space-y-3">
            <p class="text-lg sm:text-xl font-semibold text-[#FF67A4]">ยินดีต้อนรับ</p>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#111111]">
                {{ $teacher->full_name }}
            </h1>
            <p class="text-sm text-[#52525B] tabular-nums">
                รหัสประจำตัวครู {{ $teacher->first_pass_id }}
            </p>

            <form method="GET" action="{{ route('teacher.dashboard') }}" class="flex flex-wrap items-center gap-2 pt-2">
                <select id="term_id" name="term_id" class="px-3.5 py-2 border border-[#E5E5E7] rounded-lg bg-white text-sm text-[#111111]">
                    @foreach ($terms as $term)
                        <option value="{{ $term->id }}" {{ $selectedTerm?->id === $term->id ? 'selected' : '' }}>
                            {{ $term->name }}{{ $term->is_active ? ' (ปัจจุบัน)' : '' }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2 bg-[#111111] text-white rounded-lg text-xs font-semibold hover:bg-[#FF67A4] transition-colors cursor-pointer">
                    เปลี่ยนภาคเรียน
                </button>
            </form>
        </div>

        <div class="hidden md:flex md:col-span-4 justify-center">
            <div class="illus-frame max-w-[260px] w-full">
                <img src="{{ asset('img/img3.png') }}" alt="ภาพประกอบครูผู้สอน" class="w-full h-auto object-contain">
            </div>
        </div>
    </div>

    {{-- Evaluated Subjects --}}
    <div>
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-bold text-[#111111]">
                รายวิชาที่มีผลการประเมิน ({{ $selectedTerm?->name ?? 'ทุกภาคเรียน' }})
            </h2>
            <span class="text-xs text-[#52525B] tabular-nums">{{ $subjects->count() }} วิชา</span>
        </div>

        @if ($subjects->isEmpty())
            <div class="rounded-xl border border-[#E5E5E7] bg-[#F7F7F8] p-10 text-center">
                <p class="text-base font-semibold text-[#111111]">ยังไม่มีข้อมูลการประเมินจากนักเรียนในภาคเรียนนี้</p>
                <p class="mt-1 text-xs text-[#52525B]">เมื่อนักเรียนส่งแบบประเมิน รายวิชาและคะแนนสรุปจะแสดงที่นี่โดยอัตโนมัติ</p>
            </div>
        @else
            <div class="hidden sm:block rounded-xl border border-[#E5E5E7] overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-[#E5E5E7] bg-[#F7F7F8] text-xs font-semibold text-[#52525B]">
                            <th class="py-3.5 px-5 w-16 text-center">ลำดับ</th>
                            <th class="py-3.5 px-4 w-28">รหัสวิชา</th>
                            <th class="py-3.5 px-4">ชื่อวิชา</th>
                            <th class="py-3.5 px-4 text-center w-36">จำนวนการประเมิน</th>
                            <th class="py-3.5 px-4 text-center w-28">ค่าเฉลี่ย</th>
                            <th class="py-3.5 px-5 text-center w-40">ผลการประเมิน</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5E5E7] text-sm">
                        @foreach ($subjects as $idx => $subject)
                            <tr class="hover:bg-[#F7F7F8] transition-colors">
                                <td class="py-4 px-5 text-center text-xs font-semibold text-[#52525B] tabular-nums">{{ $idx + 1 }}</td>
                                <td class="py-4 px-4 font-semibold text-[#111111] tabular-nums">{{ $subject->subject_code }}</td>
                                <td class="py-4 px-4 text-[#111111]">{{ $subject->subject_name }}</td>
                                <td class="py-4 px-4 text-center font-semibold tabular-nums">{{ $subject->total_evaluations }}</td>
                                <td class="py-4 px-4 text-center font-bold text-[#FF67A4] tabular-nums">
                                    {{ number_format((float) $subject->average_score, 2) }}
                                </td>
                                <td class="py-4 px-5 text-center">
                                    <a href="{{ route('teacher.subjects.show', ['subject' => $subject->id, 'term_id' => $selectedTerm?->id]) }}"
                                       class="inline-flex items-center px-4 py-1.5 rounded-lg bg-[#FF67A4] text-white text-xs font-semibold hover:bg-[#E54B8B] transition-colors">
                                        ดูผลการประเมิน
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile Stacked Cards --}}
            <div class="sm:hidden space-y-3">
                @foreach ($subjects as $subject)
                    <div class="rounded-xl border border-[#E5E5E7] bg-white p-4 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="text-xs font-semibold text-[#FF67A4] tabular-nums">{{ $subject->subject_code }}</div>
                            <div class="text-sm font-bold text-[#111111] truncate">{{ $subject->subject_name }}</div>
                            <div class="text-xs text-[#52525B] mt-0.5 tabular-nums">
                                {{ $subject->total_evaluations }} คน · เฉลี่ย <span class="font-semibold text-[#111111]">{{ number_format((float) $subject->average_score, 2) }}</span>
                            </div>
                        </div>
                        <a href="{{ route('teacher.subjects.show', ['subject' => $subject->id, 'term_id' => $selectedTerm?->id]) }}"
                           class="shrink-0 px-3.5 py-2 rounded-lg bg-[#FF67A4] text-white text-xs font-semibold hover:bg-[#E54B8B]">
                            ดูผล
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
