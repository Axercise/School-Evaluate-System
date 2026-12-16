@extends('layouts.app')

@section('title', 'เปลี่ยนรหัสผ่าน')

@section('content')
<div class="max-w-xl mx-auto app-card p-6 sm:p-8">
    <div class="pb-5 border-b border-[#E5E5E7] mb-6">
        <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-[#111111]">เปลี่ยนรหัสผ่าน</h1>
        <p class="mt-1 text-sm text-[#52525B]">
            {{ auth()->user()->full_name }} (รหัสประจำตัว {{ auth()->user()->first_pass_id }})
        </p>
    </div>

    <form method="POST" action="{{ route('account.password.update') }}" class="space-y-5">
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

        <div class="pt-2 flex flex-col-reverse sm:flex-row items-stretch sm:items-center gap-3">
            <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="px-5 py-2.5 border border-[#E5E5E7] rounded-lg text-center text-sm text-[#111111] hover:border-[#111111]">
                กลับหน้าหลัก
            </a>
            <button type="submit" class="btn-brand-gradient px-6 py-2.5 rounded-lg text-sm font-semibold transition-all cursor-pointer">
                บันทึกรหัสผ่านใหม่
            </button>
        </div>
    </form>
</div>
@endsection
