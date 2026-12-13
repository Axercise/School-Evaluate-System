@extends('layouts.app')

@section('title', 'เปลี่ยนรหัสผ่าน')

@section('content')
<div class="max-w-xl">
    <div class="pb-6 border-b border-[#E5E5E7] mb-8">
        <p class="text-xs font-semibold text-[#FF67A4]">บัญชีผู้ใช้งาน</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-[#111111]">เปลี่ยนรหัสผ่าน</h1>
        <p class="mt-1 text-sm text-[#52525B]">
            {{ auth()->user()->full_name }} (รหัสประจำตัว {{ auth()->user()->first_pass_id }})
        </p>
    </div>

    <form method="POST" action="{{ route('account.password.update') }}" class="space-y-5 border border-[#E5E5E7] p-6 bg-white rounded-xl shadow-2xs">
        @csrf
        @method('PUT')

        <div>
            <label for="current_password" class="block text-xs font-semibold text-[#111111] mb-1.5">รหัสผ่านปัจจุบัน</label>
            <input id="current_password" name="current_password" type="password" required
                   class="w-full px-3.5 py-2.5 border border-[#E5E5E7] rounded-lg text-sm focus:outline-none focus:border-[#FF67A4] focus:ring-2 focus:ring-[#FF67A4]/20">
        </div>

        <div>
            <label for="password" class="block text-xs font-semibold text-[#111111] mb-1.5">รหัสผ่านใหม่ (อย่างน้อย 6 ตัวอักษร)</label>
            <input id="password" name="password" type="password" required minlength="6"
                   class="w-full px-3.5 py-2.5 border border-[#E5E5E7] rounded-lg text-sm focus:outline-none focus:border-[#FF67A4] focus:ring-2 focus:ring-[#FF67A4]/20">
        </div>

        <div>
            <label for="password_confirmation" class="block text-xs font-semibold text-[#111111] mb-1.5">ยืนยันรหัสผ่านใหม่</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required minlength="6"
                   class="w-full px-3.5 py-2.5 border border-[#E5E5E7] rounded-lg text-sm focus:outline-none focus:border-[#FF67A4] focus:ring-2 focus:ring-[#FF67A4]/20">
        </div>

        <div class="pt-2 flex items-center gap-3">
            <button type="submit" class="px-5 py-2.5 bg-[#FF67A4] text-white rounded-lg text-sm font-semibold hover:bg-[#E54B8B] transition-colors cursor-pointer">
                บันทึกรหัสผ่านใหม่
            </button>
            <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="px-5 py-2.5 border border-[#E5E5E7] rounded-lg text-sm text-[#111111] hover:border-[#111111]">
                กลับหน้าหลัก
            </a>
        </div>
    </form>
</div>
@endsection
