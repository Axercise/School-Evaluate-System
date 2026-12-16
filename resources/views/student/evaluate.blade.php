@extends('layouts.app')

@section('title', 'แบบประเมินครูผู้สอน')

@section('content')
<div class="mb-4">
    <a href="{{ route('student.dashboard') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-[#52525B] hover:text-[#111111]">
        <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12.5 15L7.5 10L12.5 5"/></svg>
        กลับหน้ารายวิชา
    </a>
</div>

<div class="app-card p-5 sm:p-8 lg:p-10 space-y-6 sm:space-y-8">
    {{-- Header --}}
    <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center pb-6 border-b border-[#E5E5E7]">
        <div class="md:col-span-8 space-y-1.5">
            <h1 class="text-xl sm:text-2xl font-bold text-[#111111]">แบบประเมินคุณครูผู้สอน</h1>
            <p class="text-base sm:text-lg font-semibold text-[#FF67A4]">
                รายวิชา {{ $assignment->subject->subject_code }} {{ $assignment->subject->subject_name }}
            </p>
            <p class="text-sm sm:text-base text-[#111111]">
                คุณครูผู้สอน: <span class="font-semibold">{{ $assignment->teacher->full_name }}</span>
            </p>
            <p class="text-xs text-[#52525B] pt-1">
                นักเรียนผู้ประเมิน: {{ $student->full_name }} (ม.{{ $student->class }}) · คำตอบจะไม่เปิดเผยชื่อผู้ประเมินต่อครูผู้สอน
            </p>
        </div>

        <div class="hidden md:flex md:col-span-4 justify-center">
            <div class="illus-frame max-w-[180px] w-full">
                <img src="{{ asset('img/img1.png') }}" alt="ภาพประกอบแบบประเมิน" class="w-full h-auto object-contain">
            </div>
        </div>
    </div>

    {{-- Form --}}
    <form method="POST" action="{{ route('student.evaluate.store', $assignment) }}" class="space-y-6">
        @csrf

        {{-- Scale legend on mobile --}}
        <div class="md:hidden grid grid-cols-5 gap-1 text-center text-[11px] rounded-xl bg-[#F7F7F8] border border-[#E5E5E7] p-2 tabular-nums">
            <div><span class="font-bold block">1</span><span class="text-[#52525B]">น้อยที่สุด</span></div>
            <div><span class="font-bold block">2</span><span class="text-[#52525B]">น้อย</span></div>
            <div><span class="font-bold block">3</span><span class="text-[#52525B]">ปานกลาง</span></div>
            <div><span class="font-bold block">4</span><span class="text-[#52525B]">มาก</span></div>
            <div><span class="font-bold block">5</span><span class="text-[#52525B]">มากที่สุด</span></div>
        </div>

        {{-- Single Unified Responsive Matrix (zero duplicated inputs, zero mobile scroll!) --}}
        <div class="rounded-xl border border-[#E5E5E7] overflow-hidden">
            {{-- Desktop Column Header --}}
            <div class="hidden md:grid md:grid-cols-12 items-center border-b border-[#E5E5E7] bg-[#F7F7F8] text-xs font-semibold text-[#52525B] px-5 py-3.5">
                <div class="col-span-1 text-center">ข้อ</div>
                <div class="col-span-6 pr-4">หัวข้อการประเมิน</div>
                <div class="col-span-5 grid grid-cols-5 text-center">
                    <span>น้อยที่สุด</span>
                    <span>น้อย</span>
                    <span>ปานกลาง</span>
                    <span>มาก</span>
                    <span>มากที่สุด</span>
                </div>
            </div>

            <div class="divide-y divide-[#E5E5E7]">
                @foreach ($items as $idx => $item)
                    <div class="grid grid-cols-1 md:grid-cols-12 items-center gap-3 md:gap-0 px-4 sm:px-5 py-4 hover:bg-[#F7F7F8] transition-colors">
                        <div class="md:col-span-7 flex items-start gap-3 md:pr-4">
                            <span class="shrink-0 w-7 text-center text-sm font-bold text-[#FF67A4] tabular-nums">{{ $idx + 1 }}.</span>
                            <span class="text-sm text-[#111111] leading-relaxed">{{ $item->question }}</span>
                        </div>

                        <div class="md:col-span-5 grid grid-cols-5 gap-2 md:gap-1 place-items-center pt-1 md:pt-0">
                            @for ($score = 1; $score <= 5; $score++)
                                <label class="likert-cell w-full flex justify-center cursor-pointer">
                                    <input
                                        type="radio"
                                        name="scores[{{ $item->id }}]"
                                        value="{{ $score }}"
                                        class="sr-only"
                                        {{ (string) old("scores.{$item->id}") === (string) $score ? 'checked' : '' }}
                                        required
                                    >
                                    <span class="inline-flex items-center justify-center w-full max-w-[44px] h-10 rounded-lg border border-[#E5E5E7] bg-white text-xs font-semibold text-[#111111] tabular-nums hover:border-[#FF67A4] transition-all">
                                        {{ $score }}
                                    </span>
                                </label>
                            @endfor
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Subjective Comment --}}
        <div class="space-y-2">
            <label for="content" class="block text-sm font-bold text-[#111111]">
                ข้อเสนอแนะเพิ่มเติม
            </label>
            <textarea
                id="content"
                name="content"
                rows="4"
                maxlength="2000"
                required
                placeholder="พิมพ์ข้อเสนอแนะเพิ่มเติมเพื่อพัฒนาการเรียนการสอน..."
                class="w-full px-4 py-3 rounded-xl border border-[#E5E5E7] bg-white text-sm text-[#111111] focus:outline-none focus:border-[#FF67A4] focus:ring-2 focus:ring-[#FF67A4]/20"
            >{{ old('content') }}</textarea>
        </div>

        <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-between gap-3 pt-2">
            <a href="{{ route('student.dashboard') }}" class="px-5 py-3 rounded-xl border border-[#E5E5E7] text-center text-sm text-[#111111] hover:border-[#111111]">
                ยกเลิก
            </a>
            <button type="submit" class="btn-brand-gradient px-8 py-3 rounded-xl text-sm font-semibold shadow-sm transition-all cursor-pointer">
                บันทึกผลการประเมิน
            </button>
        </div>
    </form>
</div>
@endsection
