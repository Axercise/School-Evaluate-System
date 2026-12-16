@extends('layouts.app')

@section('title', 'ระบบผู้ดูแล')

@section('content')
<div class="app-card p-5 sm:p-8 lg:p-10 space-y-6 sm:space-y-8">
    {{-- Clean Welcome Header with Original Admin Illustration --}}
    <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center pb-6 border-b border-[#E5E5E7]">
        <div class="md:col-span-8 space-y-3">
            <p class="text-lg sm:text-xl font-semibold text-[#FF67A4]">ยินดีต้อนรับ</p>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#111111]">
                Admin Console
            </h1>
            <p class="text-sm text-[#52525B]">
                ภาพรวมระบบประเมินการสอนครูผู้สอน · {{ $selectedTerm?->name ?? 'ยังไม่ได้กำหนดภาคเรียน' }}
                @if ($selectedTerm)
                    <span class="ml-1 font-semibold {{ $selectedTerm->evaluation_open ? 'text-[#16A34A]' : 'text-[#DC2626]' }}">
                        ({{ $selectedTerm->evaluation_open ? 'เปิดรับประเมิน' : 'ปิดรับประเมิน' }})
                    </span>
                @endif
            </p>

            <form method="GET" action="{{ route('admin.dashboard') }}" class="flex flex-wrap items-center gap-2 pt-1">
                <select name="term_id" class="px-3.5 py-2 border border-[#E5E5E7] rounded-lg bg-white text-sm text-[#111111]">
                    @foreach ($terms as $term)
                        <option value="{{ $term->id }}" {{ $selectedTerm?->id === $term->id ? 'selected' : '' }}>
                            {{ $term->name }}{{ $term->is_active ? ' (ปัจจุบัน)' : '' }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2 bg-[#111111] text-white rounded-lg text-xs font-semibold hover:bg-[#FF67A4] transition-colors cursor-pointer">
                    ดูข้อมูล
                </button>
            </form>
        </div>

        <div class="hidden md:flex md:col-span-4 justify-center">
            <div class="illus-frame max-w-[230px] w-full overflow-hidden rounded-xl">
                <img src="{{ asset('img/img4.jpg') }}" alt="ภาพประกอบระบบผู้ดูแล" class="w-full h-auto object-contain rounded-lg">
            </div>
        </div>
    </div>

    {{-- Compact Inline Summary Bar (replaces oversized AI KPI billboard) --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4 rounded-xl bg-[#F7F7F8] border border-[#E5E5E7] p-4 sm:p-5">
        <div>
            <div class="text-xs text-[#52525B]">ส่งแบบประเมินแล้ว</div>
            <div class="mt-0.5 text-xl sm:text-2xl font-bold text-[#FF67A4] tabular-nums">{{ number_format($completionRate, 1) }}%</div>
            <div class="text-[11px] text-[#52525B] tabular-nums">{{ $submittedEvaluations }} / {{ $expectedEvaluations }} รายการ</div>
        </div>
        <div>
            <div class="text-xs text-[#52525B]">คะแนนเฉลี่ยรวม</div>
            <div class="mt-0.5 text-xl sm:text-2xl font-bold text-[#111111] tabular-nums">{{ number_format($overallAverage, 2) }}</div>
            <div class="text-[11px] text-[#52525B]">จาก 5.00 คะแนน</div>
        </div>
        <div>
            <div class="text-xs text-[#52525B]">นักเรียน / คุณครู</div>
            <div class="mt-0.5 text-xl sm:text-2xl font-bold text-[#111111] tabular-nums">{{ $studentCount }} / {{ $teacherCount }}</div>
            <div class="text-[11px] text-[#52525B]">บัญชีในระบบ</div>
        </div>
        <div>
            <div class="text-xs text-[#52525B]">รายวิชา / คำถาม</div>
            <div class="mt-0.5 text-xl sm:text-2xl font-bold text-[#111111] tabular-nums">{{ $subjectCount }} / {{ $activeQuestionCount }}</div>
            <div class="text-[11px] text-[#52525B]">ใช้งานอยู่</div>
        </div>
    </div>

    {{-- Class Completion Breakdown --}}
    <div>
        <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
            <h2 class="text-base font-bold text-[#111111]">
                ความคืบหน้าการประเมินแยกตามห้องเรียน
            </h2>
            <span class="text-xs text-[#52525B] tabular-nums">{{ $classStats->count() }} ห้องที่มีตารางเรียน</span>
        </div>

        <div class="rounded-xl border border-[#E5E5E7] overflow-x-auto">
            <table class="w-full min-w-[540px] text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#E5E5E7] bg-[#F7F7F8] text-xs font-semibold text-[#52525B]">
                        <th class="py-3 px-5">ห้องเรียน</th>
                        <th class="py-3 px-4 text-center">นักเรียน</th>
                        <th class="py-3 px-4 text-center">รายวิชา</th>
                        <th class="py-3 px-4 text-center">ส่งแล้ว / ทั้งหมด</th>
                        <th class="py-3 px-5 w-52">ความคืบหน้า</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5E5E7] text-sm">
                    @forelse ($classStats as $stat)
                        <tr class="hover:bg-[#F7F7F8] transition-colors">
                            <td class="py-3.5 px-5 font-bold text-[#111111] tabular-nums">
                                <a href="{{ route('admin.users.index', ['class' => $stat['class'], 'role' => 'student']) }}" class="hover:text-[#FF67A4]">
                                    ม.{{ $stat['class'] }}
                                </a>
                            </td>
                            <td class="py-3.5 px-4 text-center tabular-nums">{{ $stat['students'] }}</td>
                            <td class="py-3.5 px-4 text-center tabular-nums">{{ $stat['subjects'] }}</td>
                            <td class="py-3.5 px-4 text-center tabular-nums font-semibold">
                                {{ $stat['submitted'] }} / {{ $stat['expected'] }}
                            </td>
                            <td class="py-3.5 px-5">
                                <div class="flex items-center gap-3">
                                    <div class="flex-1 h-2 rounded-full overflow-hidden bg-[#F7F7F8] border border-[#E5E5E7]">
                                        <div class="h-full bg-[#FF67A4] rounded-full" style="width: {{ $stat['percent'] }}%"></div>
                                    </div>
                                    <span class="text-xs font-semibold text-[#111111] w-10 text-right tabular-nums">{{ $stat['percent'] }}%</span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 px-6 text-center text-sm text-[#52525B]">ยังไม่มีข้อมูลความคืบหน้าในภาคเรียนนี้</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
