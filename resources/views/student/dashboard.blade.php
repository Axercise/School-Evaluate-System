@extends('layouts.app')

@section('title', 'หน้าหลักนักเรียน')

@section('content')
<div class="app-card p-5 sm:p-8 lg:p-10 space-y-6 sm:space-y-8">
    {{-- Welcome Header with Original Illustration --}}
    <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center pb-6 border-b border-[#E5E5E7]">
        <div class="md:col-span-8 space-y-3">
            <p class="text-lg sm:text-xl font-semibold text-[#FF67A4]">ยินดีต้อนรับ</p>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#111111] leading-snug">
                {{ $student->full_name }}
            </h1>
            <p class="text-sm text-[#52525B] tabular-nums">
                ม.{{ $student->class ?: '-' }} เลขที่ {{ $student->no ?: '-' }} · รหัสประจำตัว {{ $student->first_pass_id }}
                @if ($activeTerm)
                    · {{ $activeTerm->name }}
                @endif
            </p>

            @if ($activeTerm && ! $activeTerm->evaluation_open)
                <div class="inline-block rounded-lg border border-red-300 bg-red-50 px-3.5 py-2 text-sm text-red-700">
                    ขณะนี้ปิดรับการประเมินสำหรับ {{ $activeTerm->name }} แล้ว
                </div>
            @elseif ($totalSubjects > 0 && $remainingCount > 0)
                <p class="text-base font-medium text-[#111111] tabular-nums">
                    เหลือวิชาที่ต้องประเมิน <span class="text-xl font-bold text-[#FF67A4] mx-1">{{ $remainingCount }}</span> วิชา
                </p>
            @elseif ($totalSubjects > 0)
                <p class="text-base font-semibold text-[#16A34A]">
                    นักเรียนประเมินครบทุกวิชาแล้ว
                </p>
            @endif

            @if ($totalSubjects > 0)
                @php
                    $percent = (int) round(($completedCount / $totalSubjects) * 100);
                @endphp
                <div class="max-w-md pt-1">
                    <div class="flex items-center justify-between text-xs text-[#52525B] mb-1.5 tabular-nums">
                        <span>ความคืบหน้า</span>
                        <span class="font-semibold text-[#111111]">{{ $completedCount }} / {{ $totalSubjects }} วิชา ({{ $percent }}%)</span>
                    </div>
                    <div class="w-full h-2.5 rounded-full overflow-hidden bg-[#F7F7F8] border border-[#E5E5E7]">
                        <div class="h-full bg-[#FF67A4] rounded-full transition-all" style="width: {{ $percent }}%"></div>
                    </div>
                </div>
            @endif
        </div>

        <div class="hidden md:flex md:col-span-4 justify-center">
            <div class="illus-frame max-w-[230px] w-full">
                <img src="{{ asset('img/img1.png') }}" alt="ภาพประกอบนักเรียน" class="w-full h-auto object-contain">
            </div>
        </div>
    </div>

    {{-- Subjects List: Responsive Table on sm+, Stacked Cards on Mobile --}}
    <div>
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-bold text-[#111111]">รายวิชาที่เรียนในห้อง ม.{{ $student->class ?: '-' }}</h2>
            <span class="text-xs text-[#52525B] tabular-nums">{{ $totalSubjects }} วิชา</span>
        </div>

        @if ($assignments->isEmpty())
            <div class="rounded-xl border border-[#E5E5E7] bg-[#F7F7F8] py-12 px-6 text-center text-sm text-[#52525B]">
                ยังไม่มีรายวิชาที่กำหนดไว้สำหรับห้อง ม.{{ $student->class ?: '-' }} ในภาคเรียนนี้
            </div>
        @else
            {{-- Desktop / Tablet Table --}}
            <div class="hidden sm:block rounded-xl border border-[#E5E5E7] overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-[#E5E5E7] bg-[#F7F7F8] text-xs font-semibold text-[#52525B]">
                            <th class="py-3.5 px-5 w-16 text-center">ลำดับ</th>
                            <th class="py-3.5 px-4 w-28">รหัสวิชา</th>
                            <th class="py-3.5 px-4">ชื่อวิชา</th>
                            <th class="py-3.5 px-4">คุณครูผู้สอน</th>
                            <th class="py-3.5 px-5 text-center w-36">สถานะ</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5E5E7] text-sm">
                        @foreach ($assignments as $index => $assignment)
                            @php
                                $isEvaluated = $evaluatedKeys->has($assignment->teacher_id.':'.$assignment->subject_id);
                            @endphp
                            <tr class="hover:bg-[#F7F7F8] transition-colors">
                                <td class="py-4 px-5 text-center text-xs font-semibold text-[#52525B] tabular-nums">{{ $index + 1 }}</td>
                                <td class="py-4 px-4 font-semibold text-[#111111] tabular-nums">{{ $assignment->subject->subject_code }}</td>
                                <td class="py-4 px-4 text-[#111111]">{{ $assignment->subject->subject_name }}</td>
                                <td class="py-4 px-4 text-[#52525B]">{{ $assignment->teacher->full_name }}</td>
                                <td class="py-4 px-5 text-center">
                                    @if ($isEvaluated)
                                        <span class="inline-flex items-center px-3.5 py-1 rounded-lg bg-[#16A34A]/15 text-[#15803D] dark:text-[#4ADE80] text-xs font-semibold">
                                            ประเมินแล้ว
                                        </span>
                                    @elseif ($activeTerm?->evaluation_open)
                                        <a href="{{ route('student.evaluate.create', $assignment) }}"
                                           class="inline-flex items-center px-5 py-1.5 rounded-lg bg-[#FF67A4] text-white text-xs font-semibold hover:bg-[#E54B8B] transition-colors">
                                            ประเมิน
                                        </a>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-lg border border-[#E5E5E7] text-xs text-[#52525B]">
                                            ปิดประเมิน
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile Stacked Cards (zero horizontal scroll!) --}}
            <div class="sm:hidden space-y-3">
                @foreach ($assignments as $index => $assignment)
                    @php
                        $isEvaluated = $evaluatedKeys->has($assignment->teacher_id.':'.$assignment->subject_id);
                    @endphp
                    <div class="rounded-xl border border-[#E5E5E7] bg-white p-4 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="text-xs font-semibold text-[#FF67A4] tabular-nums">{{ $assignment->subject->subject_code }}</div>
                            <div class="text-sm font-bold text-[#111111] truncate">{{ $assignment->subject->subject_name }}</div>
                            <div class="text-xs text-[#52525B] mt-0.5 truncate">{{ $assignment->teacher->full_name }}</div>
                        </div>
                        <div class="shrink-0">
                            @if ($isEvaluated)
                                <span class="inline-flex items-center px-3 py-1 rounded-lg bg-[#16A34A]/15 text-[#15803D] dark:text-[#4ADE80] text-xs font-semibold">
                                    ประเมินแล้ว
                                </span>
                            @elseif ($activeTerm?->evaluation_open)
                                <a href="{{ route('student.evaluate.create', $assignment) }}"
                                   class="inline-flex items-center px-4 py-2 rounded-lg bg-[#FF67A4] text-white text-xs font-semibold hover:bg-[#E54B8B]">
                                    ประเมิน
                                </a>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-lg border border-[#E5E5E7] text-xs text-[#52525B]">
                                    ปิดประเมิน
                                </span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
