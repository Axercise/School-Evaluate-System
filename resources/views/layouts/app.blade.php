<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ระบบประเมินการสอนครูผู้สอน') — โรงเรียนเทพลีลา</title>
    <link rel="icon" type="image/png" href="{{ asset('img/tepleela_logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white text-[#111111] flex flex-col">
    @php
        $authUser = auth()->user();
        $currentActiveTerm = \App\Models\AcademicTerm::active();
    @endphp

    <header class="border-b border-[#E5E5E7] bg-white sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-4">
                <a href="{{ route($authUser->dashboardRoute()) }}" class="flex items-center gap-3 shrink-0 group">
                    <img src="{{ asset('img/tepleela_logo.png') }}" alt="โรงเรียนเทพลีลา" class="h-10 w-10 object-contain">
                    <div class="leading-tight">
                        <div class="text-sm font-bold tracking-tight text-[#111111] group-hover:text-[#FF67A4] transition-colors">
                            โรงเรียนเทพลีลา
                        </div>
                        <div class="text-xs text-[#52525B]">ระบบประเมินการสอนครูผู้สอน</div>
                    </div>
                </a>

                @if ($authUser->isAdmin())
                    <nav class="hidden md:flex items-center h-16 gap-6 text-sm" aria-label="เมนูผู้ดูแลระบบ">
                        <a href="{{ route('admin.dashboard') }}"
                           class="h-full inline-flex items-center border-b-2 transition-colors {{ request()->routeIs('admin.dashboard') ? 'border-[#FF67A4] text-[#111111] font-semibold' : 'border-transparent text-[#52525B] hover:text-[#111111]' }}">
                            ภาพรวม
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
                            ข้อคำถาม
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

                <div class="flex items-center gap-3 text-sm">
                    @if ($currentActiveTerm)
                        <span class="hidden sm:inline-flex items-center gap-2 px-3 py-1 rounded-full border border-[#E5E5E7] bg-[#F7F7F8] rounded-xl text-xs font-medium text-[#111111] tabular-nums">
                            <span class="w-2 h-2 rounded-full {{ $currentActiveTerm->evaluation_open ? 'bg-[#16A34A]' : 'bg-[#52525B]' }}"></span>
                            {{ $currentActiveTerm->name }}
                        </span>
                    @endif

                    <a href="{{ route('account.password.edit') }}"
                       class="px-3 py-1.5 border border-[#E5E5E7] rounded-lg text-xs font-medium text-[#111111] hover:border-[#111111] transition-colors">
                        เปลี่ยนรหัสผ่าน
                    </a>

                    <form method="POST" action="{{ route('logout') }}" data-confirm="ต้องการออกจากระบบหรือไม่?">
                        @csrf
                        <button type="submit"
                                class="px-3 py-1.5 bg-[#111111] text-white rounded-lg text-xs font-medium hover:bg-[#FF67A4] transition-colors cursor-pointer">
                            ออกจากระบบ
                        </button>
                    </form>
                </div>
            </div>

            @if ($authUser->isAdmin())
                <nav class="flex md:hidden items-center gap-4 overflow-x-auto py-2 border-t border-[#E5E5E7] text-xs whitespace-nowrap" aria-label="เมนูผู้ดูแลระบบมือถือ">
                    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'text-[#FF67A4] font-semibold' : 'text-[#52525B]' }}">ภาพรวม</a>
                    <a href="{{ route('admin.terms.index') }}" class="{{ request()->routeIs('admin.terms.*') ? 'text-[#FF67A4] font-semibold' : 'text-[#52525B]' }}">ภาคเรียน</a>
                    <a href="{{ route('admin.subjects.index') }}" class="{{ request()->routeIs('admin.subjects.*') ? 'text-[#FF67A4] font-semibold' : 'text-[#52525B]' }}">รายวิชา</a>
                    <a href="{{ route('admin.questions.index') }}" class="{{ request()->routeIs('admin.questions.*') ? 'text-[#FF67A4] font-semibold' : 'text-[#52525B]' }}">ข้อคำถาม</a>
                    <a href="{{ route('admin.assignments.index') }}" class="{{ request()->routeIs('admin.assignments.*') ? 'text-[#FF67A4] font-semibold' : 'text-[#52525B]' }}">ตารางสอน</a>
                    <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'text-[#FF67A4] font-semibold' : 'text-[#52525B]' }}">ผู้ใช้งาน</a>
                </nav>
            @endif
        </div>
    </header>

    <main class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if (session('success'))
            <div class="mb-6 border-l-4 border-[#FF67A4] rounded-r-lg bg-[#F7F7F8] px-4 py-3 text-sm text-[#111111] flex items-center justify-between" role="status">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 border-l-4 border-[#DC2626] rounded-r-lg bg-[#F7F7F8] px-4 py-3 text-sm text-[#DC2626] font-medium" role="alert">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 border-l-4 border-[#DC2626] rounded-r-lg bg-[#F7F7F8] px-4 py-3 text-sm text-[#111111]" role="alert">
                <p class="font-semibold text-[#DC2626] mb-1">กรุณาตรวจสอบข้อมูลอีกครั้ง</p>
                <ul class="list-disc list-inside space-y-0.5 text-[#52525B]">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-[#E5E5E7] bg-white mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2 text-xs text-[#52525B]">
            <span>โรงเรียนเทพลีลา — ระบบประเมินการสอนครูผู้สอน</span>
            <span class="tabular-nums">พัฒนาและดูแลระบบโดย นายอนรรฆ สาสุข · Laravel &amp; Tailwind CSS</span>
        </div>
    </footer>
</body>
</html>
