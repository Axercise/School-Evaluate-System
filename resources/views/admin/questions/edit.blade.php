@extends('layouts.app')

@section('title', 'แก้ไขคำถาม')

@section('content')
<div class="max-w-xl">
    <div class="pb-6 border-b border-[#E5E5E7] mb-8">
        <p class="text-xs font-semibold text-[#FF67A4]">จัดการข้อคำถาม</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-[#111111]">แก้ไขข้อคำถามแบบประเมิน</h1>
    </div>

    <form method="POST" action="{{ route('admin.questions.update', $question) }}" class="border border-[#E5E5E7] bg-white rounded-xl overflow-hidden shadow-2xs p-6 space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label for="question" class="block text-xs font-semibold text-[#111111] mb-1.5">รายละเอียดคำถาม</label>
            <textarea id="question" name="question" rows="3" required
                      class="w-full px-3.5 py-2.5 border border-[#E5E5E7] rounded-lg text-sm focus:outline-none focus:border-[#FF67A4] focus:ring-2 focus:ring-[#FF67A4]/20">{{ old('question', $question->question) }}</textarea>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="sort_order" class="block text-xs font-semibold text-[#111111] mb-1.5">ลำดับการแสดงผล</label>
                <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $question->sort_order) }}"
                       class="w-full px-3.5 py-2.5 border border-[#E5E5E7] rounded-lg text-sm tabular-nums focus:outline-none focus:border-[#FF67A4] focus:ring-2 focus:ring-[#FF67A4]/20">
            </div>
            <div class="flex items-end pb-2">
                <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $question->is_active) ? 'checked' : '' }}>
                    <span>เปิดใช้งาน</span>
                </label>
            </div>
        </div>

        <div class="pt-2 flex items-center gap-3">
            <button type="submit" class="px-6 py-2.5 bg-[#FF67A4] text-white rounded-lg text-sm font-semibold hover:bg-[#E54B8B] cursor-pointer">
                ยืนยันการแก้ไข
            </button>
            <a href="{{ route('admin.questions.index') }}" class="px-5 py-2.5 border border-[#E5E5E7] rounded-lg text-sm text-[#111111] hover:border-[#111111]">
                ยกเลิก
            </a>
        </div>
    </form>
</div>
@endsection
