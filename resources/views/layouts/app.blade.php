<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ระบบประเมินการสอนครูผู้สอน') — School Evaluate System</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('img/logo.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('theme');
                if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                    document.documentElement.classList.add('dark');
                }
            } catch (_) {}
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh flex flex-col text-[#111111]">
    @php
        $authUser = auth()->user();
        $currentActiveTerm = \App\Models\AcademicTerm::active();
    @endphp

    <header class="border-b border-[#E5E5E7] bg-white sticky top-0 z-30">
        <div class="w-full max-w-[min(1180px,94vw)] mx-auto px-2 sm:px-4">
            <div class="flex items-center justify-between h-15 sm:h-16 gap-2 sm:gap-4">
                <a href="{{ route($authUser->dashboardRoute()) }}" class="flex items-center gap-2.5 sm:gap-3 group min-w-0">
                    <img src="{{ asset('img/logo.svg') }}" alt="School Evaluate System" class="h-8 w-8 sm:h-9 sm:w-9 object-contain shrink-0">
                    <div class="hidden sm:block leading-tight truncate">
                        <div class="text-sm font-bold tracking-tight text-[#111111] group-hover:text-[#FF67A4] transition-colors truncate">
                            School Evaluate System
                        </div>
                        <div class="text-[11px] text-[#52525B]">ระบบประเมินการสอนครูผู้สอน</div>
                    </div>
                </a>

                @if ($authUser->isAdmin())
                    <nav class="hidden lg:flex items-center h-16 gap-5 text-sm" aria-label="เมนูผู้ดูแลระบบ">
                        <a href="{{ route('admin.dashboard') }}"
                           class="h-full inline-flex items-center border-b-2 transition-colors {{ request()->routeIs('admin.dashboard') ? 'border-[#FF67A4] text-[#111111] font-semibold' : 'border-transparent text-[#52525B] hover:text-[#111111]' }}">
                            หน้าหลัก
                        </a>
                        <a href="{{ route('admin.terms.index') }}"
                           class="h-full inline-flex items-center border-b-2 transition-colors {{ request()->routeIs('admin.terms.*') ? 'border-[#FF67A4] text-[#111111] font-semibold' : 'border-transparent text-[#52525B] hover:text-[#111111]' }}">
                            ภาคเรียน
                        </a>
                        <a href="{{ route('admin.subjects.index') }}"
                           class="h-full inline-flex items-center border-b-2 transition-colors {{ request()->routeIs('admin.subjects.*') ? 'border-[#FF67A4] text-[#111111] font-semibold' : 'border-transparent text-[#52525B] hover:text-[#111111]' }}">
                            รายวิชา
                        </a>
                        <a href="{{ route('admin.questions.index') }}"
                           class="h-full inline-flex items-center border-b-2 transition-colors {{ request()->routeIs('admin.questions.*') ? 'border-[#FF67A4] text-[#111111] font-semibold' : 'border-transparent text-[#52525B] hover:text-[#111111]' }}">
                            คำถาม
                        </a>
                        <a href="{{ route('admin.assignments.index') }}"
                           class="h-full inline-flex items-center border-b-2 transition-colors {{ request()->routeIs('admin.assignments.*') ? 'border-[#FF67A4] text-[#111111] font-semibold' : 'border-transparent text-[#52525B] hover:text-[#111111]' }}">
                            ตารางสอน
                        </a>
                        <a href="{{ route('admin.users.index') }}"
                           class="h-full inline-flex items-center border-b-2 transition-colors {{ request()->routeIs('admin.users.*') ? 'border-[#FF67A4] text-[#111111] font-semibold' : 'border-transparent text-[#52525B] hover:text-[#111111]' }}">
                            ผู้ใช้งาน
                        </a>
                    </nav>
                @endif

                <div class="flex items-center gap-2 sm:gap-2.5 text-sm shrink-0">
                    @if ($currentActiveTerm)
                        <span class="hidden md:inline-flex items-center gap-2 px-3 py-1 rounded-full border border-[#E5E5E7] bg-[#F7F7F8] text-xs font-medium text-[#111111] tabular-nums">
                            <span class="w-2 h-2 rounded-full {{ $currentActiveTerm->evaluation_open ? 'bg-[#16A34A]' : 'bg-[#52525B]' }}"></span>
                            {{ $currentActiveTerm->name }}
                        </span>
                    @endif

                    <button
                        type="button"
                        data-theme-toggle
                        aria-label="สลับโหมดสี"
                        title="สลับโหมดสว่าง / มืด"
                        class="inline-flex items-center justify-center w-8 h-8 border border-[#E5E5E7] rounded-lg bg-white text-[#111111] hover:border-[#FF67A4] hover:text-[#FF67A4] transition-colors cursor-pointer shrink-0"
                    >
                        <svg data-theme-icon="moon" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
                        </svg>
                        <svg data-theme-icon="sun" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="4"/>
                            <path d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32 1.41 1.41M2 12h2m16 0h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/>
                        </svg>
                    </button>

                    <a href="{{ route('account.password.edit') }}"
                       class="px-2.5 sm:px-3 py-1.5 border border-[#E5E5E7] rounded-lg text-xs font-medium text-[#111111] hover:border-[#111111] transition-colors whitespace-nowrap">
                        เปลี่ยนรหัสผ่าน
                    </a>

                    <form method="POST" action="{{ route('logout') }}" data-confirm="ต้องการออกจากระบบหรือไม่?">
                        @csrf
                        <button type="submit"
                                class="px-2.5 sm:px-3 py-1.5 bg-[#111111] text-white rounded-lg text-xs font-medium hover:bg-[#FF67A4] transition-colors cursor-pointer whitespace-nowrap">
                            ออกจากระบบ
                        </button>
                    </form>
                </div>
            </div>

            @if ($authUser->isAdmin())
                <nav class="flex lg:hidden items-center gap-4 overflow-x-auto py-2.5 border-t border-[#E5E5E7] text-xs whitespace-nowrap" aria-label="เมนูผู้ดูแลระบบมือถือ">
                    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'text-[#FF67A4] font-semibold' : 'text-[#52525B]' }}">หน้าหลัก</a>
                    <a href="{{ route('admin.terms.index') }}" class="{{ request()->routeIs('admin.terms.*') ? 'text-[#FF67A4] font-semibold' : 'text-[#52525B]' }}">ภาคเรียน</a>
                    <a href="{{ route('admin.subjects.index') }}" class="{{ request()->routeIs('admin.subjects.*') ? 'text-[#FF67A4] font-semibold' : 'text-[#52525B]' }}">รายวิชา</a>
                    <a href="{{ route('admin.questions.index') }}" class="{{ request()->routeIs('admin.questions.*') ? 'text-[#FF67A4] font-semibold' : 'text-[#52525B]' }}">คำถาม</a>
                    <a href="{{ route('admin.assignments.index') }}" class="{{ request()->routeIs('admin.assignments.*') ? 'text-[#FF67A4] font-semibold' : 'text-[#52525B]' }}">ตารางสอน</a>
                    <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'text-[#FF67A4] font-semibold' : 'text-[#52525B]' }}">ผู้ใช้งาน</a>
                </nav>
            @endif
        </div>
    </header>

    <main class="flex-1 w-full max-w-[min(1180px,94vw)] mx-auto px-2 sm:px-4 py-5 sm:py-7 lg:py-8">
        @if (session('success'))
            <div class="mb-5 rounded-xl border border-[#FF67A4]/35 bg-[#FFF0F6] px-4 py-3 text-sm text-[#111111]" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-5 rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700 font-medium" role="alert">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                <p class="font-semibold mb-1">กรุณาตรวจสอบข้อมูลอีกครั้ง</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-[#E5E5E7] bg-white mt-auto">
        <div class="w-full max-w-[min(1180px,94vw)] mx-auto px-2 sm:px-4 py-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-1 text-xs text-[#52525B]">
            <span>School Evaluate System — ระบบประเมินการสอนครูผู้สอน</span>
            <span>{{ $currentActiveTerm?->name ?? '' }}</span>
        </div>
    </footer>
</body>
</html>
