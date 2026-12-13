@extends('layouts.app')

@section('title', 'รายวิชาที่มีผลประเมินของครู')

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <a href="{{ route('admin.users.index', ['role' => 'teacher']) }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-[#52525B] hover:text-[#111111]">
        <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12.5 15L7.5 10L12.5 5"/></svg>
        กลับรายชื่อผู้ใช้งาน
    </a>

    <form method="GET" action="{{ route('admin.users.teacher-evaluations', $user) }}" class="flex items-center gap-2">
        <select name="term_id" class="px-3 py-1.5 border border-[#E5E5E7] rounded-lg bg-white text-xs">
            @foreach ($terms as $term)
                <option value="{{ $term->id }}" {{ $selectedTerm?->id === $term->id ? 'selected' : '' }}>{{ $term->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-3 py-1.5 bg-[#111111] text-white rounded-lg text-xs font-semibold cursor-pointer">แสดง</button>
    </form>
</div>

<div class="pb-6 border-b border-[#E5E5E7] mb-8">
    <p class="text-xs font-semibold text-[#FF67A4]">ผลการประเมินครูผู้สอน · {{ $selectedTerm?->name }}</p>
    <h1 class="mt-2 text-2xl font-bold text-[#111111]">{{ $user->full_name }}</h1>
    <p class="mt-1 text-sm text-[#52525B] tabular-nums">รหัสประจำตัวครู {{ $user->first_pass_id }}</p>
</div>

<div class="border border-[#E5E5E7] bg-white rounded-xl shadow-2xs overflow-x-auto">
    @if ($subjects->isEmpty())
        <div class="p-12 text-center text-sm text-[#52525B]">คุณครูท่านนี้ยังไม่มีข้อมูลการประเมินจากนักเรียนในภาคเรียนนี้</div>
    @else
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#E5E5E7] bg-[#F7F7F8] text-xs font-semibold text-[#52525B]">
                    <th class="py-3.5 px-5 w-16">ลำดับ</th>
                    <th class="py-3.5 px-4 w-32">รหัสวิชา</th>
                    <th class="py-3.5 px-4">ชื่อรายวิชา</th>
                    <th class="py-3.5 px-4 text-center w-36">จำนวนการประเมิน</th>
                    <th class="py-3.5 px-4 text-center w-28">ค่าเฉลี่ย</th>
                    <th class="py-3.5 px-5 text-right w-40">รายละเอียด</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E5E5E7] text-sm">
                @foreach ($subjects as $idx => $subject)
                    <tr class="hover:bg-[#F7F7F8]">
                        <td class="py-4 px-5 text-xs font-bold text-[#52525B] tabular-nums">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                        <td class="py-4 px-4 font-semibold tabular-nums">{{ $subject->subject_code }}</td>
                        <td class="py-4 px-4">{{ $subject->subject_name }}</td>
                        <td class="py-4 px-4 text-center font-semibold tabular-nums">{{ $subject->total_evaluations }}</td>
                        <td class="py-4 px-4 text-center font-bold text-[#FF67A4] tabular-nums">{{ number_format((float) $subject->average_score, 2) }}</td>
                        <td class="py-4 px-5 text-right">
                            <a href="{{ route('admin.users.teacher-evaluation-summary', ['user' => $user, 'subject' => $subject->id, 'term_id' => $selectedTerm?->id]) }}"
                               class="inline-block px-3.5 py-1.5 bg-[#FF67A4] text-white rounded-lg text-xs font-semibold hover:bg-[#E54B8B] transition-colors">
                                ดูสรุปผล
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
