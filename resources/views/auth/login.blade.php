@extends('layouts.guest')

@section('title', 'เข้าสู่ระบบ')

@section('content')
<div class="flex-1 grid grid-cols-1 lg:grid-cols-12 min-h-screen">
    {{-- Left editorial authentication column --}}
    <div class="lg:col-span-5 flex flex-col justify-between px-8 sm:px-12 lg:px-14 py-10 border-b lg:border-b-0 lg:border-r border-[#E5E5E7] bg-white">
        <div class="flex items-center gap-4">
            <img src="{{ asset('img/tepleela_logo.png') }}" alt="ตราโรงเรียนเทพลีลา" class="w-14 h-14 object-contain">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-[#FF67A4]">โรงเรียนเทพลีลา</p>
                <h1 class="text-xl font-bold tracking-tight text-[#111111]">ระบบประเมินการสอนครูผู้สอน</h1>
            </div>
        </div>

        <div class="my-12 max-w-md w-full">
            <div class="mb-8 pb-4 border-b border-[#E5E5E7]">
                <h2 class="text-3xl font-bold tracking-tight text-[#111111]">เข้าสู่ระบบ</h2>
                <p class="mt-2 text-sm text-[#52525B]">
                    ใช้รหัสประจำตัวนักเรียน ครู หรือผู้ดูแลระบบ และรหัสผ่าน (ค่าเริ่มต้นคือเลขประจำตัวประชาชน 13 หลัก)
                </p>
            </div>

            @if (session('success'))
                <div class="mb-6 border-l-4 border-[#FF67A4] rounded-r-lg bg-[#F7F7F8] px-4 py-3 text-sm text-[#111111]">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 border-l-4 border-[#DC2626] rounded-r-lg bg-[#F7F7F8] px-4 py-3 text-sm text-[#DC2626] font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="first_pass_id" class="block text-xs font-semibold text-[#111111] mb-1.5">
                        รหัสประจำตัวนักเรียน / ครู / ผู้ดูแล
                    </label>
                    <input
                        id="first_pass_id"
                        name="first_pass_id"
                        type="text"
                        inputmode="numeric"
                        maxlength="20"
                        value="{{ old('first_pass_id') }}"
                        placeholder="เช่น 30001"
                        required
                        autofocus
                        class="w-full px-3.5 py-3 border border-[#E5E5E7] rounded-lg bg-white text-sm text-[#111111] tabular-nums focus:outline-none focus:border-[#FF67A4] focus:ring-2 focus:ring-[#FF67A4]/20 transition-colors"
                    >
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-[#111111] mb-1.5">
                        รหัสผ่าน / เลขประจำตัวประชาชน
                    </label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        maxlength="64"
                        placeholder="กรอกรหัสผ่าน"
                        required
                        class="w-full px-3.5 py-3 border border-[#E5E5E7] rounded-lg bg-white text-sm text-[#111111] tabular-nums focus:outline-none focus:border-[#FF67A4] focus:ring-2 focus:ring-[#FF67A4]/20 transition-colors"
                    >
                </div>

                <div class="pt-2">
                    <button
                        type="submit"
                        class="w-full py-3.5 px-6 bg-[#FF67A4] text-white rounded-lg text-sm font-semibold hover:bg-[#E54B8B] transition-colors cursor-pointer"
                    >
                        เข้าสู่ระบบ
                    </button>
                </div>
            </form>
        </div>

        <div class="pt-6 border-t border-[#E5E5E7] text-xs text-[#52525B] space-y-1">
            <p class="font-medium text-[#111111]">พัฒนาและดูแลระบบโดย นายอนรรฆ สาสุข</p>
            <p>Copyright &copy; Tammadon Suksa. All rights reserved.</p>
        </div>
    </div>

    {{-- Right Swiss grid feature panel --}}
    <div class="lg:col-span-7 bg-[#F7F7F8] flex flex-col justify-between p-8 sm:p-12 lg:p-16">
        @php
            $activeTerm = \App\Models\AcademicTerm::active();
        @endphp

        <div class="grid grid-cols-2 sm:grid-cols-3 border border-[#E5E5E7] bg-white rounded-xl overflow-hidden shadow-2xs">
            <div class="p-4 border-r border-[#E5E5E7]">
                <div class="text-xs text-[#52525B]">ภาคเรียนปัจจุบัน</div>
                <div class="mt-1 text-base font-bold text-[#111111] tabular-nums">
                    {{ $activeTerm?->name ?? 'ยังไม่กำหนด' }}
                </div>
            </div>
            <div class="p-4 sm:border-r border-[#E5E5E7]">
                <div class="text-xs text-[#52525B]">สถานะระบบประเมิน</div>
                <div class="mt-1 text-base font-bold {{ $activeTerm?->evaluation_open ? 'text-[#111111]' : 'text-[#FF67A4]' }}">
                    {{ $activeTerm?->evaluation_open ? 'เปิดรับการประเมิน' : 'ปิดรับการประเมิน' }}
                </div>
            </div>
            <div class="p-4 col-span-2 sm:col-span-1 border-t sm:border-t-0 border-[#E5E5E7]">
                <div class="text-xs text-[#52525B]">ความเป็นส่วนตัว</div>
                <div class="mt-1 text-base font-bold text-[#111111]">ไม่เปิดเผยชื่อผู้ตอบ</div>
            </div>
        </div>

        <div class="my-10 flex items-center justify-center">
            <div class="border border-[#E5E5E7] bg-white rounded-xl overflow-hidden shadow-2xs p-8 max-w-md w-full">
                <img src="{{ asset('img/img2.png') }}" alt="ภาพประกอบแบบประเมินการสอน" class="w-full h-auto object-contain">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 border-t border-[#E5E5E7] pt-6 gap-6">
            <div>
                <div class="text-2xl font-bold text-[#FF67A4] tabular-nums">01</div>
                <div class="mt-1 text-sm font-semibold text-[#111111]">สำหรับนักเรียน</div>
                <p class="mt-1 text-xs text-[#52525B] leading-relaxed">ประเมินรายวิชาตามตารางเรียนของห้องครบทุกวิชาอย่างเป็นความลับ</p>
            </div>
            <div>
                <div class="text-2xl font-bold text-[#FF67A4] tabular-nums">02</div>
                <div class="mt-1 text-sm font-semibold text-[#111111]">สำหรับครูผู้สอน</div>
                <p class="mt-1 text-xs text-[#52525B] leading-relaxed">ดูสรุปค่าเฉลี่ยรายข้อ ข้อเสนอแนะ และส่งออกรายงาน CSV ได้ทันที</p>
            </div>
            <div>
                <div class="text-2xl font-bold text-[#FF67A4] tabular-nums">03</div>
                <div class="mt-1 text-sm font-semibold text-[#111111]">สำหรับผู้ดูแลระบบ</div>
                <p class="mt-1 text-xs text-[#52525B] leading-relaxed">จัดการภาคเรียน รายวิชา คำถาม ตารางสอน และนำเข้าผู้ใช้งานผ่าน CSV</p>
            </div>
        </div>
    </div>
</div>
@endsection
