@extends('layouts.app')

@section('title', 'รายละเอียดคำตอบแบบประเมิน')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.users.student-evaluations', [$user, 'term_id' => $evaluation->academic_term_id]) }}"
       class="inline-flex items-center gap-1.5 text-xs font-medium text-[#52525B] hover:text-[#111111]">
        <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12.5 15L7.5 10L12.5 5"/></svg>
        กลับหน้ารายการของนักเรียน
    </a>
</div>

<div class="pb-6 border-b border-[#E5E5E7] mb-8">
    <p class="text-xs font-semibold text-[#FF67A4]">ตรวจสอบแบบประเมินรายบุคคล · {{ $evaluation->academicTerm?->name }}</p>
    <h1 class="mt-2 text-2xl font-bold text-[#111111]">
        {{ $evaluation->subject->subject_code }} {{ $evaluation->subject->subject_name }}
    </h1>
    <p class="mt-1 text-sm text-[#111111]">ครูผู้สอน: <span class="font-semibold">{{ $evaluation->teacher->full_name }}</span></p>
    <p class="mt-1 text-xs text-[#52525B]">ผู้ประเมิน: {{ $user->full_name }} (ม.{{ $user->class }} เลขที่ {{ $user->no }})</p>
</div>

<div class="border border-[#E5E5E7] bg-white rounded-xl shadow-2xs overflow-x-auto mb-6">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="border-b border-[#E5E5E7] bg-[#F7F7F8] text-xs font-semibold text-[#52525B]">
                <th class="py-3.5 px-5 w-16">ข้อ</th>
                <th class="py-3.5 px-4">รายการประเมิน</th>
                <th class="py-3.5 px-2 text-center w-16">1</th>
                <th class="py-3.5 px-2 text-center w-16">2</th>
                <th class="py-3.5 px-2 text-center w-16">3</th>
                <th class="py-3.5 px-2 text-center w-16">4</th>
                <th class="py-3.5 px-2 text-center w-16">5</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#E5E5E7] text-sm">
            @foreach ($items as $idx => $item)
                @php
                    $givenScore = $answersByItem->get($item->id)?->score;
                @endphp
                <tr>
                    <td class="py-3.5 px-5 text-xs font-bold text-[#FF67A4] tabular-nums">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                    <td class="py-3.5 px-4 text-[#111111]">{{ $item->question }}</td>
                    @for ($s = 1; $s <= 5; $s++)
                        <td class="py-3 px-2 text-center">
                            @if ($givenScore === $s)
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-[#FF67A4] text-white rounded-lg text-xs font-bold tabular-nums">{{ $s }}</span>
                            @else
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-[#E5E5E7] text-xs text-[#A1A1AA] tabular-nums">{{ $s }}</span>
                            @endif
                        </td>
                    @endfor
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="border border-[#E5E5E7] bg-[#F7F7F8] rounded-xl p-6">
    <div class="text-xs font-semibold text-[#52525B] mb-2">ข้อเสนอแนะเพิ่มเติม</div>
    <p class="text-sm text-[#111111] whitespace-pre-line">{{ $evaluation->subjective?->content ?? '—' }}</p>
</div>
@endsection
