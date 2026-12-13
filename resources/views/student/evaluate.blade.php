@extends('layouts.app')

@section('title', 'แบบประเมินครูผู้สอน')

@section('content')
<div class="mb-6">
    <a href="{{ route('student.dashboard') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-[#52525B] hover:text-[#111111]">
        <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12.5 15L7.5 10L12.5 5"/></svg>
        กลับหน้ารายวิชา
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 border border-[#E5E5E7] bg-white rounded-xl overflow-hidden shadow-2xs mb-8">
    <div class="lg:col-span-8 p-6 sm:p-8 border-b lg:border-b-0 lg:border-r border-[#E5E5E7]">
        <p class="text-xs font-semibold text-[#FF67A4]">แบบประเมินการสอนครูผู้สอน · {{ $activeTerm->name }}</p>
        <h1 class="mt-2 text-2xl font-bold tracking-tight text-[#111111]">
            {{ $assignment->subject->subject_code }} {{ $assignment->subject->subject_name }}
        </h1>
        <p class="mt-1 text-base text-[#111111]">
            ครูผู้สอน: <span class="font-semibold">{{ $assignment->teacher->full_name }}</span>
        </p>
        <p class="mt-2 text-xs text-[#52525B]">
            นักเรียนผู้ประเมิน: {{ $student->full_name }} (ม.{{ $student->class }}) — ข้อมูลผู้ตอบจะไม่ถูกเปิดเผยต่อครูผู้สอน
        </p>
    </div>
    <div class="lg:col-span-4 bg-[#F7F7F8] p-6 sm:p-8 flex flex-col justify-center">
        <div class="text-xs font-semibold text-[#111111] mb-2">เกณฑ์ระดับคะแนน</div>
        <div class="grid grid-cols-5 gap-1 text-center text-xs tabular-nums">
            <div class="border border-[#E5E5E7] bg-white rounded-xl overflow-hidden shadow-2xs py-2"><div class="font-bold">1</div><div class="text-[10px] text-[#52525B]">น้อยที่สุด</div></div>
            <div class="border border-[#E5E5E7] bg-white rounded-xl overflow-hidden shadow-2xs py-2"><div class="font-bold">2</div><div class="text-[10px] text-[#52525B]">น้อย</div></div>
            <div class="border border-[#E5E5E7] bg-white rounded-xl overflow-hidden shadow-2xs py-2"><div class="font-bold">3</div><div class="text-[10px] text-[#52525B]">ปานกลาง</div></div>
            <div class="border border-[#E5E5E7] bg-white rounded-xl overflow-hidden shadow-2xs py-2"><div class="font-bold">4</div><div class="text-[10px] text-[#52525B]">มาก</div></div>
            <div class="border border-[#E5E5E7] bg-white rounded-xl overflow-hidden shadow-2xs py-2"><div class="font-bold">5</div><div class="text-[10px] text-[#52525B]">มากที่สุด</div></div>
        </div>
    </div>
</div>

<form method="POST" action="{{ route('student.evaluate.store', $assignment) }}" class="space-y-8">
    @csrf

    <div class="border border-[#E5E5E7] bg-white rounded-xl shadow-2xs overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#E5E5E7] bg-[#F7F7F8] text-xs font-semibold text-[#52525B]">
                    <th class="py-3.5 px-5 w-16">ข้อ</th>
                    <th class="py-3.5 px-4">รายการประเมิน</th>
                    <th class="py-3.5 px-2 text-center w-20">น้อยที่สุด (1)</th>
                    <th class="py-3.5 px-2 text-center w-20">น้อย (2)</th>
                    <th class="py-3.5 px-2 text-center w-20">ปานกลาง (3)</th>
                    <th class="py-3.5 px-2 text-center w-20">มาก (4)</th>
                    <th class="py-3.5 px-2 text-center w-20">มากที่สุด (5)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E5E5E7] text-sm">
                @foreach ($items as $idx => $item)
                    <tr class="hover:bg-[#F7F7F8] transition-colors">
                        <td class="py-4 px-5 font-bold text-[#FF67A4] tabular-nums">
                            {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}
                        </td>
                        <td class="py-4 px-4 text-[#111111]">
                            {{ $item->question }}
                        </td>
                        @for ($score = 1; $score <= 5; $score++)
                            <td class="py-3 px-2 text-center">
                                <label class="likert-cell inline-block cursor-pointer">
                                    <input
                                        type="radio"
                                        name="scores[{{ $item->id }}]"
                                        value="{{ $score }}"
                                        class="sr-only"
                                        {{ (string) old("scores.{$item->id}") === (string) $score ? 'checked' : '' }}
                                        required
                                    >
                                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-lg border border-[#E5E5E7] bg-white text-xs font-semibold text-[#111111] tabular-nums hover:border-[#111111] transition-colors">
                                        {{ $score }}
                                    </span>
                                </label>
                            </td>
                        @endfor
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="border border-[#E5E5E7] bg-white rounded-xl overflow-hidden shadow-2xs p-6">
        <label for="content" class="block text-sm font-bold text-[#111111] mb-2">
            ข้อเสนอแนะเพิ่มเติม
        </label>
        <p class="text-xs text-[#52525B] mb-3">
            กรุณาแสดงความคิดเห็นอย่างสร้างสรรค์เพื่อการพัฒนาการเรียนการสอน
        </p>
        <textarea
            id="content"
            name="content"
            rows="4"
            maxlength="2000"
            required
            placeholder="พิมพ์ข้อเสนอแนะเพิ่มเติม..."
            class="w-full px-4 py-3 border border-[#E5E5E7] rounded-lg text-sm text-[#111111] focus:outline-none focus:border-[#FF67A4] focus:ring-2 focus:ring-[#FF67A4]/20"
        >{{ old('content') }}</textarea>
    </div>

    <div class="flex items-center justify-between pt-2">
        <a href="{{ route('student.dashboard') }}" class="px-5 py-3 border border-[#E5E5E7] rounded-lg text-sm text-[#111111] hover:border-[#111111]">
            ยกเลิก
        </a>
        <button type="submit" class="px-8 py-3 bg-[#FF67A4] text-white rounded-lg text-sm font-semibold hover:bg-[#E54B8B] transition-colors cursor-pointer">
            บันทึกผลการประเมิน
        </button>
    </div>
</form>
@endsection
