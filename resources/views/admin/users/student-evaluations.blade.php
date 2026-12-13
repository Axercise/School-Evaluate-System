@extends('layouts.app')

@section('title', 'สถานะการประเมินของนักเรียน')

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <a href="{{ route('admin.users.index', ['role' => 'student', 'class' => $user->class]) }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-[#52525B] hover:text-[#111111]">
        <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12.5 15L7.5 10L12.5 5"/></svg>
        กลับรายชื่อผู้ใช้งาน
    </a>

    <form method="GET" action="{{ route('admin.users.student-evaluations', $user) }}" class="flex items-center gap-2">
        <select name="term_id" class="px-3 py-1.5 border border-[#E5E5E7] rounded-lg bg-white text-xs">
            @foreach ($terms as $term)
                <option value="{{ $term->id }}" {{ $selectedTerm?->id === $term->id ? 'selected' : '' }}>{{ $term->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-3 py-1.5 bg-[#111111] text-white rounded-lg text-xs font-semibold cursor-pointer">แสดง</button>
    </form>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 border border-[#E5E5E7] bg-white rounded-xl overflow-hidden shadow-2xs mb-8">
    <div class="sm:col-span-2 p-6 border-b sm:border-b-0 sm:border-r border-[#E5E5E7]">
        <p class="text-xs font-semibold text-[#FF67A4]">ผลการประเมินของนักเรียน · {{ $selectedTerm?->name }}</p>
        <h1 class="mt-2 text-2xl font-bold text-[#111111]">{{ $user->full_name }}</h1>
        <p class="mt-1 text-sm text-[#52525B] tabular-nums">ม.{{ $user->class ?: '-' }} เลขที่ {{ $user->no ?: '-' }} · รหัส {{ $user->first_pass_id }}</p>
    </div>
    <div class="p-6 bg-[#F7F7F8]">
        <div class="text-xs text-[#52525B]">วิชาที่ยังไม่ประเมิน</div>
        <div class="mt-1 text-4xl font-bold tabular-nums {{ $remainingCount > 0 ? 'text-[#FF67A4]' : 'text-[#111111]' }}">
            {{ $remainingCount }} <span class="text-base font-normal text-[#52525B]">/ {{ $totalSubjects }}</span>
        </div>
        <div class="mt-1 text-xs text-[#52525B]">
            {{ $remainingCount === 0 && $totalSubjects > 0 ? 'ประเมินครบทุกวิชาแล้ว' : "ประเมินแล้ว {$completedCount} วิชา" }}
        </div>
    </div>
</div>

<div class="border border-[#E5E5E7] bg-white rounded-xl shadow-2xs overflow-x-auto">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="border-b border-[#E5E5E7] bg-[#F7F7F8] text-xs font-semibold text-[#52525B]">
                <th class="py-3.5 px-5 w-16">ลำดับ</th>
                <th class="py-3.5 px-4 w-32">รหัสวิชา</th>
                <th class="py-3.5 px-4">ชื่อรายวิชา</th>
                <th class="py-3.5 px-4">ครูผู้สอน</th>
                <th class="py-3.5 px-5 text-right w-48">สถานะ</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#E5E5E7] text-sm">
            @forelse ($assignments as $idx => $assignment)
                @php
                    $evaluation = $evaluationsByKey->get($assignment->teacher_id.':'.$assignment->subject_id);
                @endphp
                <tr class="hover:bg-[#F7F7F8]">
                    <td class="py-4 px-5 text-xs font-bold text-[#52525B] tabular-nums">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                    <td class="py-4 px-4 font-semibold tabular-nums">{{ $assignment->subject->subject_code }}</td>
                    <td class="py-4 px-4">{{ $assignment->subject->subject_name }}</td>
                    <td class="py-4 px-4 text-[#52525B]">{{ $assignment->teacher->full_name }}</td>
                    <td class="py-4 px-5 text-right">
                        @if ($evaluation)
                            <a href="{{ route('admin.users.student-evaluation-detail', [$user, $evaluation]) }}"
                               class="inline-block px-3.5 py-1.5 bg-[#111111] text-white rounded-lg text-xs font-semibold hover:bg-[#FF67A4] transition-colors">
                                ตรวจสอบคำตอบ
                            </a>
                        @else
                            <span class="inline-block px-3 py-1 border border-[#FF67A4] text-[#FF67A4] text-xs font-medium">ยังไม่ประเมิน</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="py-10 px-6 text-center text-sm text-[#52525B]">ยังไม่มีตารางเรียนในภาคเรียนนี้</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
