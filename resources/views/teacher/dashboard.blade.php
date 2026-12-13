@extends('layouts.app')

@section('title', 'หน้าหลักครูผู้สอน')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 border border-[#E5E5E7] bg-white rounded-xl overflow-hidden shadow-2xs mb-8">
    <div class="lg:col-span-8 p-6 sm:p-8 border-b lg:border-b-0 lg:border-r border-[#E5E5E7]">
        <p class="text-xs font-semibold text-[#FF67A4]">ครูผู้สอน</p>
        <h1 class="mt-2 text-2xl sm:text-3xl font-bold tracking-tight text-[#111111]">
            {{ $teacher->full_name }}
        </h1>
        <p class="mt-1 text-sm text-[#52525B] tabular-nums">
            รหัสประจำตัวครู {{ $teacher->first_pass_id }} · ข้อมูลผลการประเมินแสดงเฉพาะรายวิชาของท่านเท่านั้น
        </p>
    </div>
    <div class="lg:col-span-4 bg-[#F7F7F8] p-6 sm:p-8 flex flex-col justify-center">
        <form method="GET" action="{{ route('teacher.dashboard') }}" class="space-y-2">
            <label for="term_id" class="block text-xs font-semibold text-[#52525B]">เลือกภาคเรียน</label>
            <div class="flex gap-2">
                <select id="term_id" name="term_id" class="flex-1 px-3 py-2 border border-[#E5E5E7] rounded-lg bg-white text-sm text-[#111111]">
                    @foreach ($terms as $term)
                        <option value="{{ $term->id }}" {{ $selectedTerm?->id === $term->id ? 'selected' : '' }}>
                            {{ $term->name }}{{ $term->is_active ? ' (ปัจจุบัน)' : '' }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2 bg-[#111111] text-white rounded-lg text-xs font-semibold hover:bg-[#FF67A4] cursor-pointer">
                    แสดง
                </button>
            </div>
        </form>
    </div>
</div>

<div class="border border-[#E5E5E7] bg-white rounded-xl overflow-hidden shadow-2xs">
    <div class="px-6 py-4 border-b border-[#E5E5E7] flex items-center justify-between">
        <h2 class="text-sm font-bold text-[#111111]">
            รายวิชาที่มีผลการประเมิน ({{ $selectedTerm?->name ?? 'ทุกภาคเรียน' }})
        </h2>
        <span class="text-xs text-[#52525B] tabular-nums">{{ $subjects->count() }} รายวิชา</span>
    </div>

    @if ($subjects->isEmpty())
        <div class="p-12 text-center">
            <p class="text-base font-semibold text-[#111111]">ยังไม่มีข้อมูลการประเมินจากนักเรียนในภาคเรียนนี้</p>
            <p class="mt-1 text-xs text-[#52525B]">เมื่อนักเรียนส่งแบบประเมิน รายวิชาและคะแนนสรุปจะแสดงในตารางนี้โดยอัตโนมัติ</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#E5E5E7] bg-[#F7F7F8] text-xs font-semibold text-[#52525B]">
                        <th class="py-3.5 px-6 w-20">ลำดับ</th>
                        <th class="py-3.5 px-4 w-32">รหัสวิชา</th>
                        <th class="py-3.5 px-4">ชื่อรายวิชา</th>
                        <th class="py-3.5 px-4 text-center w-36">จำนวนการประเมิน</th>
                        <th class="py-3.5 px-4 text-center w-32">คะแนนเฉลี่ย</th>
                        <th class="py-3.5 px-6 text-right w-44">ผลการประเมิน</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5E5E7] text-sm">
                    @foreach ($subjects as $idx => $subject)
                        <tr class="hover:bg-[#F7F7F8]">
                            <td class="py-4 px-6 text-xs font-bold text-[#52525B] tabular-nums">
                                {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}
                            </td>
                            <td class="py-4 px-4 font-semibold text-[#111111] tabular-nums">{{ $subject->subject_code }}</td>
                            <td class="py-4 px-4 text-[#111111]">{{ $subject->subject_name }}</td>
                            <td class="py-4 px-4 text-center font-semibold tabular-nums">{{ $subject->total_evaluations }}</td>
                            <td class="py-4 px-4 text-center font-bold text-[#FF67A4] tabular-nums">
                                {{ number_format((float) $subject->average_score, 2) }}
                            </td>
                            <td class="py-4 px-6 text-right">
                                <a href="{{ route('teacher.subjects.show', ['subject' => $subject->id, 'term_id' => $selectedTerm?->id]) }}"
                                   class="inline-flex items-center px-4 py-1.5 bg-[#FF67A4] text-white rounded-lg text-xs font-semibold hover:bg-[#E54B8B] transition-colors">
                                    ดูผลการประเมิน
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
