@extends('layouts.app')

@section('title', 'สรุปผลประเมินครูผู้สอน (ผู้ดูแล)')

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <a href="{{ route('admin.users.teacher-evaluations', ['user' => $user, 'term_id' => $selectedTerm?->id]) }}"
       class="inline-flex items-center gap-1.5 text-xs font-medium text-[#52525B] hover:text-[#111111]">
        <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12.5 15L7.5 10L12.5 5"/></svg>
        กลับหน้ารายวิชาของครู
    </a>

    <form method="GET" action="{{ route('admin.users.teacher-evaluation-summary', [$user, $subject]) }}" class="flex items-center gap-2">
        <select name="term_id" class="px-3 py-1.5 border border-[#E5E5E7] rounded-lg bg-white text-xs">
            @foreach ($terms as $term)
                <option value="{{ $term->id }}" {{ $selectedTerm?->id === $term->id ? 'selected' : '' }}>{{ $term->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-3 py-1.5 border border-[#111111] rounded-lg text-xs font-semibold hover:bg-[#111111] hover:text-white cursor-pointer">
            เปลี่ยนภาคเรียน
        </button>
    </form>
</div>

<div class="pb-6 border-b border-[#E5E5E7] mb-8">
    <p class="text-xs font-semibold text-[#FF67A4]">สรุปผลประเมิน (ผู้ดูแลระบบ) · {{ $selectedTerm?->name ?? 'ทุกภาคเรียน' }}</p>
    <h1 class="mt-2 text-2xl sm:text-3xl font-bold tracking-tight text-[#111111]">
        {{ $subject->subject_code }} {{ $subject->subject_name }}
    </h1>
    <p class="mt-1 text-sm text-[#52525B]">ครูผู้สอน: {{ $user->full_name }} (รหัส {{ $user->first_pass_id }})</p>
</div>

@include('partials.summary-panel', [
    'summary' => $summary,
    'exportUrl' => route('admin.users.teacher-evaluation-export', ['user' => $user, 'subject' => $subject, 'term_id' => $selectedTerm?->id]),
])
@endsection
