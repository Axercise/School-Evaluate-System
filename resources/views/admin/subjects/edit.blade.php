@extends('layouts.app')

@section('title', 'แก้ไขรายวิชา')

@section('content')
<div class="max-w-xl">
    <div class="pb-6 border-b border-[#E5E5E7] mb-8">
        <p class="text-xs font-semibold text-[#FF67A4]">จัดการรายวิชา</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-[#111111]">แก้ไขข้อมูลรายวิชา</h1>
    </div>

    <form method="POST" action="{{ route('admin.subjects.update', $subject) }}" class="border border-[#E5E5E7] bg-white rounded-xl overflow-hidden shadow-2xs p-6 space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label for="subject_code" class="block text-xs font-semibold text-[#111111] mb-1.5">รหัสวิชา</label>
            <input id="subject_code" name="subject_code" type="text" value="{{ old('subject_code', $subject->subject_code) }}" required
                   class="w-full px-3.5 py-2.5 border border-[#E5E5E7] rounded-lg text-sm focus:outline-none focus:border-[#FF67A4] focus:ring-2 focus:ring-[#FF67A4]/20">
        </div>

        <div>
            <label for="subject_name" class="block text-xs font-semibold text-[#111111] mb-1.5">ชื่อรายวิชา</label>
            <input id="subject_name" name="subject_name" type="text" value="{{ old('subject_name', $subject->subject_name) }}" required
                   class="w-full px-3.5 py-2.5 border border-[#E5E5E7] rounded-lg text-sm focus:outline-none focus:border-[#FF67A4] focus:ring-2 focus:ring-[#FF67A4]/20">
        </div>

        <div class="pt-2 flex items-center gap-3">
            <button type="submit" class="px-6 py-2.5 bg-[#FF67A4] text-white rounded-lg text-sm font-semibold hover:bg-[#E54B8B] cursor-pointer">
                บันทึกการแก้ไข
            </button>
            <a href="{{ route('admin.subjects.index') }}" class="px-5 py-2.5 border border-[#E5E5E7] rounded-lg text-sm text-[#111111] hover:border-[#111111]">
                ยกเลิก
            </a>
        </div>
    </form>
</div>
@endsection
