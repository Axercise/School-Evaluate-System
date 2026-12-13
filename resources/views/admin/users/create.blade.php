@extends('layouts.app')

@section('title', 'เพิ่มผู้ใช้งานใหม่')

@section('content')
<div class="max-w-2xl">
    <div class="pb-6 border-b border-[#E5E5E7] mb-8">
        <p class="text-xs font-semibold text-[#FF67A4]">จัดการผู้ใช้งาน</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-[#111111]">เพิ่มข้อมูลผู้ใช้งาน</h1>
    </div>

    <form method="POST" action="{{ route('admin.users.store') }}" class="border border-[#E5E5E7] bg-white rounded-xl overflow-hidden shadow-2xs p-6 space-y-5">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label for="prefix" class="block text-xs font-semibold text-[#111111] mb-1.5">คำนำหน้า</label>
                <select id="prefix" name="prefix" class="w-full px-3 py-2.5 border border-[#E5E5E7] rounded-lg bg-white text-sm">
                    <option value="">—</option>
                    @foreach ($prefixes as $prefix)
                        <option value="{{ $prefix }}" {{ old('prefix') === $prefix ? 'selected' : '' }}>{{ $prefix }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="firstname" class="block text-xs font-semibold text-[#111111] mb-1.5">ชื่อ</label>
                <input id="firstname" name="firstname" type="text" value="{{ old('firstname') }}" required
                       class="w-full px-3.5 py-2.5 border border-[#E5E5E7] rounded-lg text-sm focus:outline-none focus:border-[#FF67A4] focus:ring-2 focus:ring-[#FF67A4]/20">
            </div>
            <div>
                <label for="lastname" class="block text-xs font-semibold text-[#111111] mb-1.5">นามสกุล</label>
                <input id="lastname" name="lastname" type="text" value="{{ old('lastname') }}" required
                       class="w-full px-3.5 py-2.5 border border-[#E5E5E7] rounded-lg text-sm focus:outline-none focus:border-[#FF67A4] focus:ring-2 focus:ring-[#FF67A4]/20">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label for="role" class="block text-xs font-semibold text-[#111111] mb-1.5">บทบาท</label>
                <select id="role" name="role" required data-role-select class="w-full px-3 py-2.5 border border-[#E5E5E7] rounded-lg bg-white text-sm">
                    <option value="student" {{ old('role', 'student') === 'student' ? 'selected' : '' }}>นักเรียน</option>
                    <option value="teacher" {{ old('role') === 'teacher' ? 'selected' : '' }}>ครูผู้สอน</option>
                    <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>ผู้ดูแลระบบ</option>
                </select>
            </div>
            <div data-student-field>
                <label for="class" class="block text-xs font-semibold text-[#111111] mb-1.5">ห้องเรียน (นักเรียน)</label>
                <select id="class" name="class" data-required-student class="w-full px-3 py-2.5 border border-[#E5E5E7] rounded-lg bg-white text-sm tabular-nums">
                    <option value="">— เลือกห้อง —</option>
                    @foreach ($classes as $room)
                        <option value="{{ $room }}" {{ old('class') === $room ? 'selected' : '' }}>ม.{{ $room }}</option>
                    @endforeach
                </select>
            </div>
            <div data-student-field>
                <label for="no" class="block text-xs font-semibold text-[#111111] mb-1.5">เลขที่ (นักเรียน)</label>
                <input id="no" name="no" type="text" maxlength="10" value="{{ old('no') }}" placeholder="เช่น 1"
                       class="w-full px-3.5 py-2.5 border border-[#E5E5E7] rounded-lg text-sm tabular-nums focus:outline-none focus:border-[#FF67A4] focus:ring-2 focus:ring-[#FF67A4]/20">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-[#E5E5E7]">
            <div>
                <label for="first_pass_id" class="block text-xs font-semibold text-[#111111] mb-1.5">รหัสประจำตัวนักเรียน / ครู (ตัวเลข)</label>
                <input id="first_pass_id" name="first_pass_id" type="text" inputmode="numeric" maxlength="20" value="{{ old('first_pass_id') }}" required placeholder="เช่น 30010"
                       class="w-full px-3.5 py-2.5 border border-[#E5E5E7] rounded-lg text-sm tabular-nums focus:outline-none focus:border-[#FF67A4] focus:ring-2 focus:ring-[#FF67A4]/20">
            </div>
            <div>
                <label for="password" class="block text-xs font-semibold text-[#111111] mb-1.5">รหัสผ่านเริ่มต้น / เลขประจำตัวประชาชน (13 หลัก)</label>
                <input id="password" name="password" type="password" maxlength="64" required placeholder="จะถูกเข้ารหัสด้วย bcrypt ทันที"
                       class="w-full px-3.5 py-2.5 border border-[#E5E5E7] rounded-lg text-sm tabular-nums focus:outline-none focus:border-[#FF67A4] focus:ring-2 focus:ring-[#FF67A4]/20">
            </div>
        </div>

        <div class="pt-2 flex items-center gap-3">
            <button type="submit" class="px-6 py-2.5 bg-[#FF67A4] text-white rounded-lg text-sm font-semibold hover:bg-[#E54B8B] cursor-pointer">
                เพิ่มข้อมูลผู้ใช้งาน
            </button>
            <a href="{{ route('admin.users.index') }}" class="px-5 py-2.5 border border-[#E5E5E7] rounded-lg text-sm text-[#111111] hover:border-[#111111]">
                ยกเลิก
            </a>
        </div>
    </form>
</div>
@endsection
