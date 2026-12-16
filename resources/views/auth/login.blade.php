@extends('layouts.guest')

@section('title', 'ระบบประเมินครูผู้สอน')

@section('content')
<div class="login-page-shell min-h-dvh w-full bg-white flex items-center justify-center p-4 sm:p-6 lg:p-8">
    <div
        class="login-card-shell w-full max-w-[min(1200px,92vw)] lg:h-[clamp(500px,84dvh,740px)] bg-white rounded-[15px] shadow-[0_7px_29px_0_rgba(100,100,111,0.2)] grid grid-cols-1 lg:grid-cols-2 items-stretch p-5 sm:p-8 lg:p-[clamp(1.75rem,3vw,3rem)] gap-6 lg:gap-[clamp(1.5rem,3vw,2.75rem)]"
    >

        {{-- Left Column: Responsive Login Form Box --}}
        <div class="flex flex-col justify-between h-full w-full max-w-[420px] mx-auto py-1 sm:py-2 min-h-0">
            <div class="my-auto lg:my-0">
                <div class="mb-4 lg:mb-5">
                    <img src="{{ asset('img/logo.svg') }}" alt="School Evaluate System" class="w-12 h-12 sm:w-14 sm:h-14 object-contain">
                </div>

                <div class="text-base sm:text-lg xl:text-xl font-semibold tracking-tight mb-4 lg:mb-5 leading-snug">
                    <span class="text-[#111111]/80">ระบบประเมินการสอนของคุณครู | </span>
                    <span class="text-[#FF67A4]">School Evaluate System</span>
                </div>

                <hr class="border-black/15 mb-5 lg:mb-7">

                @if (session('success'))
                    <div class="mb-4 rounded-[10px] border border-[#FF67A4]/40 bg-[#FFF0F6] px-4 py-2.5 text-xs sm:text-sm text-[#111111]">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 rounded-[10px] border border-red-300 bg-red-50 px-4 py-2.5 text-xs sm:text-sm text-red-700 font-medium">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.submit') }}" class="space-y-4 lg:space-y-5">
                    @csrf

                    <div>
                        <input
                            id="first_pass_id"
                            name="first_pass_id"
                            type="text"
                            inputmode="numeric"
                            pattern="[0-9]*"
                            maxlength="20"
                            value="{{ old('first_pass_id') }}"
                            placeholder="รหัสประจำตัวนักเรียน / ครู / ผู้ดูแล"
                            required
                            autofocus
                            class="block w-full h-11 sm:h-12 px-4 rounded-[10px] border border-black/10 bg-white text-sm text-[#111111] tabular-nums shadow-[0_7px_29px_0_rgba(100,100,111,0.16)] transition-all duration-200 ease-out focus:outline-none focus:border-[#FF67A4]/60 focus:shadow-[0_0_15px_rgba(255,35,123,0.22)]"
                        >
                    </div>

                    <div>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            maxlength="64"
                            placeholder="รหัสประจำตัวประชาชน / รหัสผ่าน"
                            required
                            class="block w-full h-11 sm:h-12 px-4 rounded-[10px] border border-black/10 bg-white text-sm text-[#111111] tabular-nums shadow-[0_7px_29px_0_rgba(100,100,111,0.16)] transition-all duration-200 ease-out focus:outline-none focus:border-[#FF67A4]/60 focus:shadow-[0_0_15px_rgba(255,35,123,0.22)]"
                        >
                    </div>

                    <div class="pt-1 flex justify-center">
                        <button
                            type="submit"
                            style="background-image: linear-gradient(to bottom right, rgb(255, 103, 164), #000000);"
                            class="w-full h-11 sm:h-12 rounded-[10px] text-white text-sm font-medium shadow-[0_7px_29px_0_rgba(100,100,111,0.25)] transition-all duration-200 ease-out hover:scale-[1.02] hover:brightness-110 active:scale-[0.99] cursor-pointer"
                        >
                            เข้าสู่ระบบ
                        </button>
                    </div>
                </form>
            </div>

            <div class="pt-6 lg:pt-4 text-xs sm:text-sm text-[#52525B] space-y-0.5">
                <p class="font-medium text-[#111111]">School Evaluate System</p>
                <p>ระบบประเมินการสอนครูผู้สอนออนไลน์</p>
            </div>
        </div>

        {{-- Right Column: Fluidly Scaling Gradient Illustration Panel --}}
        <div
            style="background-image: linear-gradient(to top right, rgba(255, 103, 164, 0.65), #000000);"
            class="hidden lg:flex items-center justify-center w-full h-full min-h-0 rounded-[15px] p-[clamp(1.25rem,3vw,2.75rem)] overflow-hidden"
        >
            <img
                src="{{ asset('img/img2.png') }}"
                alt="ภาพประกอบระบบประเมินการสอน"
                class="max-h-full max-w-full w-auto h-auto object-contain drop-shadow-xl"
            >
        </div>

    </div>
</div>
@endsection
