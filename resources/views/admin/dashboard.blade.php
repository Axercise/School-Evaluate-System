@extends('layouts.app')

@section('title', 'แผงควบคุมผู้ดูแลระบบ')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 border-b border-[#E5E5E7] mb-8">
    <div>
        <p class="text-xs font-semibold text-[#FF67A4]">แผงควบคุมผู้ดูแลระบบ</p>
        <h1 class="mt-1 text-3xl font-bold tracking-tight text-[#111111]">ภาพรวมระบบประเมินการสอน</h1>
    </div>

    <form method="GET" action="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
        <select name="term_id" class="px-3 py-2 border border-[#E5E5E7] rounded-lg bg-white text-sm text-[#111111]">
            @foreach ($terms as $term)
                <option value="{{ $term->id }}" {{ $selectedTerm?->id === $term->id ? 'selected' : '' }}>
                    {{ $term->name }}{{ $term->is_active ? ' (ปัจจุบัน)' : '' }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 bg-[#111111] text-white rounded-lg text-xs font-semibold hover:bg-[#FF67A4] cursor-pointer">
            ดูข้อมูล
        </button>
    </form>
</div>

{{-- Oversized Swiss KPI Strip --}}
<div class="grid grid-cols-2 lg:grid-cols-4 border border-[#E5E5E7] bg-white rounded-xl overflow-hidden shadow-2xs mb-8">
    <div class="p-6 border-b lg:border-b-0 border-r border-[#E5E5E7]">
        <div class="text-xs text-[#52525B]">อัตราการส่งแบบประเมิน</div>
        <div class="mt-2 text-4xl sm:text-5xl font-bold tracking-tight text-[#FF67A4] tabular-nums">
            {{ number_format($completionRate, 1) }}%
        </div>
        <div class="mt-2 text-xs text-[#52525B] tabular-nums">{{ $submittedEvaluations }} / {{ $expectedEvaluations }} รายการ</div>
    </div>

    <div class="p-6 border-b lg:border-b-0 lg:border-r border-[#E5E5E7]">
        <div class="text-xs text-[#52525B]">คะแนนเฉลี่ยทั้งโรงเรียน</div>
        <div class="mt-2 text-4xl sm:text-5xl font-bold tracking-tight text-[#111111] tabular-nums">
            {{ number_format($overallAverage, 2) }}
        </div>
        <div class="mt-2 text-xs text-[#52525B]">จากคะแนนเต็ม 5.00</div>
    </div>

    <div class="p-6 border-r border-[#E5E5E7]">
        <div class="text-xs text-[#52525B]">นักเรียน / ครูผู้สอน</div>
        <div class="mt-2 text-4xl sm:text-5xl font-bold tracking-tight text-[#111111] tabular-nums">
            {{ $studentCount }} <span class="text-lg font-normal text-[#52525B]">/ {{ $teacherCount }}</span>
        </div>
        <div class="mt-2 text-xs text-[#52525B]">บัญชีผู้ใช้งานในระบบ</div>
    </div>

    <div class="p-6 bg-[#F7F7F8]">
        <div class="text-xs text-[#52525B]">รายวิชา / ข้อคำถามที่ใช้งาน</div>
        <div class="mt-2 text-4xl sm:text-5xl font-bold tracking-tight text-[#111111] tabular-nums">
            {{ $subjectCount }} <span class="text-lg font-normal text-[#52525B]">/ {{ $activeQuestionCount }}</span>
        </div>
        <div class="mt-2 text-xs font-semibold {{ $selectedTerm?->evaluation_open ? 'text-[#111111]' : 'text-[#FF67A4]' }}">
            {{ $selectedTerm?->evaluation_open ? 'เปิดรับการประเมิน' : 'ปิดรับการประเมิน' }}
        </div>
    </div>
</div>

{{-- Management Modules Grid --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 border border-[#E5E5E7] bg-white rounded-xl overflow-hidden shadow-2xs mb-8">
    @php
        $modules = [
            ['01', 'จัดการภาคเรียน', 'เปิด-ปิดช่วงประเมิน และเปลี่ยนภาคเรียน', route('admin.terms.index')],
            ['02', 'จัดการรายวิชา', 'เพิ่ม แก้ไข ค้นหา และลบรายวิชา', route('admin.subjects.index')],
            ['03', 'จัดการข้อคำถาม', 'กำหนดคำถาม ลำดับ และเปิด-ปิดข้อคำถาม', route('admin.questions.index')],
            ['04', 'จัดตารางสอนรายห้อง', 'เชื่อมรายวิชาและครูผู้สอนในห้อง ม.1–ม.6', route('admin.assignments.index')],
            ['05', 'ผู้ใช้งาน & นำเข้า CSV', 'จัดการนักเรียน ครู ตรวจผล และนำเข้า CSV', route('admin.users.index')],
        ];
    @endphp
    @foreach ($modules as $idx => [$num, $title, $desc, $href])
        <a href="{{ $href }}"
           class="group p-6 flex flex-col justify-between hover:bg-[#F7F7F8] transition-colors {{ $idx < count($modules) - 1 ? 'border-b lg:border-b-0 lg:border-r border-[#E5E5E7]' : '' }}">
            <div>
                <div class="text-2xl font-bold text-[#FF67A4] tabular-nums">{{ $num }}</div>
                <div class="mt-3 text-sm font-bold text-[#111111] group-hover:text-[#FF67A4] transition-colors">{{ $title }}</div>
                <p class="mt-1 text-xs text-[#52525B] leading-relaxed">{{ $desc }}</p>
            </div>
            <div class="mt-5 text-xs font-semibold text-[#111111] inline-flex items-center gap-1">
                จัดการ
                <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M7.5 5L12.5 10L7.5 15"/></svg>
            </div>
        </a>
    @endforeach
</div>

{{-- Class Completion Breakdown --}}
<div class="border border-[#E5E5E7] bg-white rounded-xl overflow-hidden shadow-2xs">
    <div class="px-6 py-4 border-b border-[#E5E5E7] flex items-center justify-between">
        <h2 class="text-sm font-bold text-[#111111]">ความคืบหน้าการประเมินแยกตามห้องเรียน ({{ $selectedTerm?->name ?? '-' }})</h2>
        <span class="text-xs text-[#52525B] tabular-nums">{{ $classStats->count() }} ห้องที่มีตารางเรียน</span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#E5E5E7] bg-[#F7F7F8] text-xs font-semibold text-[#52525B]">
                    <th class="py-3 px-6">ห้องเรียน</th>
                    <th class="py-3 px-4 text-center">นักเรียน</th>
                    <th class="py-3 px-4 text-center">รายวิชา</th>
                    <th class="py-3 px-4 text-center">ส่งแล้ว / เป้าหมาย</th>
                    <th class="py-3 px-6 w-64">ความคืบหน้า</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E5E5E7] text-sm">
                @forelse ($classStats as $stat)
                    <tr class="hover:bg-[#F7F7F8]">
                        <td class="py-3.5 px-6 font-bold text-[#111111] tabular-nums">
                            <a href="{{ route('admin.users.index', ['class' => $stat['class'], 'role' => 'student']) }}" class="hover:text-[#FF67A4]">
                                ม.{{ $stat['class'] }}
                            </a>
                        </td>
                        <td class="py-3.5 px-4 text-center tabular-nums">{{ $stat['students'] }}</td>
                        <td class="py-3.5 px-4 text-center tabular-nums">{{ $stat['subjects'] }}</td>
                        <td class="py-3.5 px-4 text-center tabular-nums font-semibold">
                            {{ $stat['submitted'] }} / {{ $stat['expected'] }}
                        </td>
                        <td class="py-3.5 px-6">
                            <div class="flex items-center gap-3">
                                <div class="flex-1 h-2.5 rounded-full overflow-hidden bg-[#F7F7F8] border border-[#E5E5E7]">
                                    <div class="h-full bg-[#FF67A4]" style="width: {{ $stat['percent'] }}%"></div>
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
@endsection
