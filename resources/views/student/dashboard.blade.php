@extends('layouts.app')

@section('title', 'หน้าหลักนักเรียน')

@section('content')
{{-- Swiss Asymmetric Header + Progress Counter --}}
<div class="grid grid-cols-1 lg:grid-cols-12 border border-[#E5E5E7] bg-white rounded-xl overflow-hidden shadow-2xs mb-8">
    <div class="lg:col-span-8 p-6 sm:p-8 border-b lg:border-b-0 lg:border-r border-[#E5E5E7] flex flex-col justify-between gap-6">
        <div>
            <p class="text-xs font-semibold text-[#FF67A4]">
                นักเรียน · {{ $activeTerm?->name ?? 'ยังไม่ได้กำหนดภาคเรียน' }}
            </p>
            <h1 class="mt-2 text-2xl sm:text-3xl font-bold tracking-tight text-[#111111]">
                {{ $student->full_name }}
            </h1>
            <p class="mt-1 text-sm text-[#52525B] tabular-nums">
                มัธยมศึกษาปีที่ {{ $student->class ?: '-' }} · เลขที่ {{ $student->no ?: '-' }} · รหัสนักเรียน {{ $student->first_pass_id }}
            </p>
        </div>

        @if ($activeTerm && ! $activeTerm->evaluation_open)
            <div class="border-l-4 border-[#DC2626] rounded-r-lg bg-[#F7F7F8] px-4 py-3 text-sm text-[#111111]">
                ขณะนี้ปิดรับการประเมินสำหรับ {{ $activeTerm->name }} แล้ว
            </div>
        @elseif ($totalSubjects > 0 && $remainingCount === 0)
            <div class="border-l-4 border-[#FF67A4] rounded-r-lg bg-[#F7F7F8] px-4 py-3 text-sm font-medium text-[#111111]">
                นักเรียนประเมินครบทุกวิชาในภาคเรียนนี้เรียบร้อยแล้ว
            </div>
        @endif

        @if ($totalSubjects > 0)
            <div>
                @php
                    $percent = (int) round(($completedCount / $totalSubjects) * 100);
                @endphp
                <div class="flex items-center justify-between text-xs text-[#52525B] mb-2 tabular-nums">
                    <span>ความคืบหน้าการประเมิน</span>
                    <span class="font-semibold text-[#111111]">{{ $completedCount }} / {{ $totalSubjects }} วิชา ({{ $percent }}%)</span>
                </div>
                <div class="w-full h-2.5 rounded-full overflow-hidden bg-[#F7F7F8] border border-[#E5E5E7]">
                    <div class="h-full bg-[#FF67A4] transition-all" style="width: {{ $percent }}%"></div>
                </div>
            </div>
        @endif
    </div>

    <div class="lg:col-span-4 bg-[#F7F7F8] p-6 sm:p-8 flex flex-col justify-between">
        <div>
            <div class="text-xs font-semibold text-[#52525B]">วิชาที่เหลือต้องประเมิน</div>
            <div class="mt-2 text-6xl font-bold tracking-tight tabular-nums {{ $remainingCount > 0 ? 'text-[#FF67A4]' : 'text-[#111111]' }}">
                {{ str_pad((string) $remainingCount, 2, '0', STR_PAD_LEFT) }}
            </div>
            <p class="mt-2 text-xs text-[#52525B] tabular-nums">
                ประเมินแล้ว {{ $completedCount }} จากทั้งหมด {{ $totalSubjects }} รายวิชา
            </p>
        </div>
        <div class="mt-6 pt-4 border-t border-[#E5E5E7] flex items-center justify-between">
            <span class="text-xs text-[#52525B]">สถานะระบบ</span>
            <span class="text-xs font-semibold {{ $activeTerm?->evaluation_open ? 'text-[#111111]' : 'text-[#FF67A4]' }}">
                {{ $activeTerm?->evaluation_open ? 'เปิดประเมิน' : 'ปิดประเมิน' }}
            </span>
        </div>
    </div>
</div>

{{-- Subjects Table --}}
<div class="border border-[#E5E5E7] bg-white rounded-xl overflow-hidden shadow-2xs">
    <div class="px-6 py-4 border-b border-[#E5E5E7] flex items-center justify-between">
        <h2 class="text-sm font-bold text-[#111111]">รายวิชาที่เรียนในห้อง ม.{{ $student->class ?: '-' }}</h2>
        <span class="text-xs text-[#52525B] tabular-nums">{{ $totalSubjects }} รายการ</span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#E5E5E7] bg-[#F7F7F8] text-xs font-semibold text-[#52525B]">
                    <th class="py-3.5 px-6 w-20">ลำดับ</th>
                    <th class="py-3.5 px-4 w-32">รหัสวิชา</th>
                    <th class="py-3.5 px-4">ชื่อรายวิชา</th>
                    <th class="py-3.5 px-4">ครูผู้สอน</th>
                    <th class="py-3.5 px-6 text-right w-44">สถานะ / ดำเนินการ</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E5E5E7] text-sm">
                @forelse ($assignments as $index => $assignment)
                    @php
                        $isEvaluated = $evaluatedKeys->has($assignment->teacher_id.':'.$assignment->subject_id);
                    @endphp
                    <tr class="hover:bg-[#F7F7F8] transition-colors">
                        <td class="py-4 px-6 text-xs font-semibold text-[#52525B] tabular-nums">
                            {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                        </td>
                        <td class="py-4 px-4 font-semibold text-[#111111] tabular-nums">
                            {{ $assignment->subject->subject_code }}
                        </td>
                        <td class="py-4 px-4 text-[#111111]">
                            {{ $assignment->subject->subject_name }}
                        </td>
                        <td class="py-4 px-4 text-[#52525B]">
                            {{ $assignment->teacher->full_name }}
                        </td>
                        <td class="py-4 px-6 text-right">
                            @if ($isEvaluated)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 border border-[#111111] bg-[#111111] text-white rounded-lg text-xs font-medium">
                                    ประเมินแล้ว
                                </span>
                            @elseif ($activeTerm?->evaluation_open)
                                <a href="{{ route('student.evaluate.create', $assignment) }}"
                                   class="inline-flex items-center px-4 py-1.5 bg-[#FF67A4] text-white rounded-lg text-xs font-semibold hover:bg-[#E54B8B] transition-colors">
                                    ประเมิน
                                </a>
                            @else
                                <span class="inline-flex items-center px-3 py-1 border border-[#E5E5E7] rounded-lg text-xs text-[#52525B]">
                                    ปิดรับประเมิน
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-12 px-6 text-center text-sm text-[#52525B]">
                            ยังไม่มีรายวิชาที่กำหนดไว้สำหรับห้อง ม.{{ $student->class ?: '-' }} ในภาคเรียนนี้
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
