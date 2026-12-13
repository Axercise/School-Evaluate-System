@extends('layouts.app')

@section('title', 'จัดการผู้ใช้งาน')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 border-b border-[#E5E5E7] mb-6">
    <div>
        <p class="text-xs font-semibold text-[#FF67A4]">จัดการผู้ใช้งาน &amp; ตรวจสอบผลประเมิน</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-[#111111]">นักเรียน ครูผู้สอน และผู้ดูแลระบบ</h1>
    </div>

    <div class="flex items-center gap-2 flex-wrap">
        <a href="{{ route('admin.users.import') }}"
           class="px-4 py-2.5 border border-[#111111] rounded-lg text-[#111111] text-xs font-semibold hover:bg-[#111111] hover:text-white transition-colors">
            นำเข้า CSV
        </a>
        <a href="{{ route('admin.users.create') }}"
           class="px-4 py-2.5 bg-[#FF67A4] text-white rounded-lg text-xs font-semibold hover:bg-[#E54B8B] transition-colors">
            + เพิ่มผู้ใช้งาน
        </a>
    </div>
</div>

{{-- Unified Filter Bar --}}
<form method="GET" action="{{ route('admin.users.index') }}" class="mb-6 border border-[#E5E5E7] bg-[#F7F7F8] rounded-xl p-4 grid grid-cols-1 sm:grid-cols-12 gap-3">
    <input type="text" name="keyword" value="{{ $keyword }}" placeholder="ค้นหาชื่อ นามสกุล หรือรหัสประจำตัว..."
           class="sm:col-span-5 px-3.5 py-2 border border-[#E5E5E7] rounded-lg bg-white text-sm focus:outline-none focus:border-[#FF67A4] focus:ring-2 focus:ring-[#FF67A4]/20">

    <select name="role" class="sm:col-span-2 px-3 py-2 border border-[#E5E5E7] rounded-lg bg-white text-sm">
        <option value="">ทุกบทบาท</option>
        <option value="student" {{ $roleFilter === 'student' ? 'selected' : '' }}>นักเรียน</option>
        <option value="teacher" {{ $roleFilter === 'teacher' ? 'selected' : '' }}>ครูผู้สอน</option>
        <option value="admin" {{ $roleFilter === 'admin' ? 'selected' : '' }}>ผู้ดูแลระบบ</option>
    </select>

    <select name="class" class="sm:col-span-2 px-3 py-2 border border-[#E5E5E7] rounded-lg bg-white text-sm tabular-nums">
        <option value="">ทุกห้องเรียน</option>
        @foreach ($classes as $room)
            <option value="{{ $room }}" {{ $classFilter === $room ? 'selected' : '' }}>ม.{{ $room }}</option>
        @endforeach
    </select>

    <div class="sm:col-span-3 flex gap-2">
        <button type="submit" class="flex-1 px-4 py-2 bg-[#111111] text-white rounded-lg text-xs font-semibold hover:bg-[#FF67A4] cursor-pointer">
            ค้นหา
        </button>
        @if ($keyword !== '' || $classFilter !== '' || $roleFilter !== '')
            <a href="{{ route('admin.users.index') }}" class="px-3 py-2 border border-[#E5E5E7] rounded-lg bg-white text-xs font-medium text-[#111111] inline-flex items-center">
                ล้าง
            </a>
        @endif
    </div>
</form>

<p class="mb-3 text-xs text-[#52525B]">
    เพื่อความปลอดภัยตาม PDPA รหัสผ่านถูกเข้ารหัสด้วย bcrypt และแสดงเฉพาะเลขประจำตัวประชาชนแบบปกปิดบางส่วน
</p>

<div class="border border-[#E5E5E7] bg-white rounded-xl shadow-2xs overflow-x-auto">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="border-b border-[#E5E5E7] bg-[#F7F7F8] text-xs font-semibold text-[#52525B]">
                <th class="py-3.5 px-4 w-16">ลำดับ</th>
                <th class="py-3.5 px-3 w-28">รหัสประจำตัว</th>
                <th class="py-3.5 px-4">ชื่อ–นามสกุล</th>
                <th class="py-3.5 px-3 text-center w-24">ห้อง / เลขที่</th>
                <th class="py-3.5 px-3 text-center w-24">บทบาท</th>
                <th class="py-3.5 px-3 w-40">บัตรประชาชน (ปกปิด)</th>
                <th class="py-3.5 px-3 text-center w-32">ผลประเมิน</th>
                <th class="py-3.5 px-4 text-right w-36">จัดการ</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#E5E5E7] text-sm">
            @forelse ($users as $idx => $user)
                <tr class="hover:bg-[#F7F7F8]">
                    <td class="py-3.5 px-4 text-xs font-semibold text-[#52525B] tabular-nums">
                        {{ $users->firstItem() + $idx }}
                    </td>
                    <td class="py-3.5 px-3 font-bold text-[#111111] tabular-nums">{{ $user->first_pass_id }}</td>
                    <td class="py-3.5 px-4 text-[#111111]">{{ $user->full_name }}</td>
                    <td class="py-3.5 px-3 text-center text-xs text-[#52525B] tabular-nums">
                        @if ($user->isStudent())
                            ม.{{ $user->class ?: '-' }} / {{ $user->no ?: '-' }}
                        @else
                            —
                        @endif
                    </td>
                    <td class="py-3.5 px-3 text-center">
                        @if ($user->isAdmin())
                            <span class="px-2.5 py-0.5 rounded-full bg-[#111111] text-white rounded-lg text-xs font-medium">ผู้ดูแล</span>
                        @elseif ($user->isTeacher())
                            <span class="px-2.5 py-0.5 rounded-full border border-[#111111] rounded-lg text-[#111111] text-xs font-medium">คุณครู</span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full border border-[#E5E5E7] text-[#52525B] text-xs">นักเรียน</span>
                        @endif
                    </td>
                    <td class="py-3.5 px-3 text-xs text-[#52525B] tabular-nums">
                        {{ $user->citizen_id_masked ?? '—' }}
                    </td>
                    <td class="py-3.5 px-3 text-center">
                        @if ($user->isStudent())
                            <a href="{{ route('admin.users.student-evaluations', $user) }}"
                               class="inline-block px-3 py-1 bg-[#111111] text-white rounded-lg text-xs font-medium hover:bg-[#FF67A4] transition-colors">
                                ดูผลประเมิน
                            </a>
                        @elseif ($user->isTeacher())
                            <a href="{{ route('admin.users.teacher-evaluations', $user) }}"
                               class="inline-block px-3 py-1 bg-[#FF67A4] text-white rounded-lg text-xs font-medium hover:bg-[#E54B8B] transition-colors">
                                สรุปผลประเมิน
                            </a>
                        @else
                            <span class="text-xs text-[#A1A1AA]">—</span>
                        @endif
                    </td>
                    <td class="py-3.5 px-4 text-right">
                        <div class="inline-flex items-center gap-2">
                            <a href="{{ route('admin.users.edit', $user) }}"
                               class="px-2.5 py-1 border border-[#E5E5E7] rounded-lg text-xs hover:border-[#111111]">
                                แก้ไข
                            </a>
                            @if ($user->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                      data-confirm="ต้องการลบผู้ใช้งาน {{ $user->full_name }} และข้อมูลที่เชื่อมโยงทั้งหมดหรือไม่?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 border border-[#DC2626] rounded-lg text-xs text-[#DC2626] hover:bg-[#DC2626] hover:text-white cursor-pointer">
                                        ลบ
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="py-10 px-6 text-center text-sm text-[#52525B]">ไม่พบผู้ใช้งานตามเงื่อนไขที่ค้นหา</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $users->links() }}
</div>
@endsection
