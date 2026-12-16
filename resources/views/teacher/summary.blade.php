@extends('layouts.app')

@section('title', 'สรุปผลการประเมินรายวิชา')

@section('content')
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <a href="{{ route('teacher.dashboard', ['term_id' => $selectedTerm?->id]) }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-[#52525B] hover:text-[#111111]">
        <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12.5 15L7.5 10L12.5 5"/></svg>
        กลับหน้ารายวิชาของฉัน
    </a>

    <form method="GET" action="{{ route('teacher.subjects.show', $subject) }}" class="flex items-center gap-2">
        <select name="term_id" class="px-3 py-1.5 border border-[#E5E5E7] rounded-lg bg-white text-xs text-[#111111]">
            @foreach ($terms as $term)
                <option value="{{ $term->id }}" {{ $selectedTerm?->id === $term->id ? 'selected' : '' }}>
                    {{ $term->name }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="px-3 py-1.5 border border-[#E5E5E7] rounded-lg text-xs font-semibold text-[#111111] hover:border-[#111111] cursor-pointer">
            เปลี่ยนภาคเรียน
        </button>
    </form>
</div>

<div class="app-card p-5 sm:p-8 lg:p-10 space-y-6">
    <div class="pb-5 border-b border-[#E5E5E7]">
        <h1 class="text-xl sm:text-2xl font-bold text-[#111111]">
            {{ $subject->subject_code }} {{ $subject->subject_name }}
        </h1>
        <p class="mt-1 text-sm text-[#52525B]">
            ครูผู้สอน: {{ $teacher->full_name }} · {{ $selectedTerm?->name ?? 'ทุกภาคเรียน' }}
        </p>
    </div>

    @include('partials.summary-panel', [
        'summary' => $summary,
        'exportUrl' => route('teacher.subjects.export', ['subject' => $subject, 'term_id' => $selectedTerm?->id]),
    ])
</div>
@endsection
