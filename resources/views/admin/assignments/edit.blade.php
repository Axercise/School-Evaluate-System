@extends('layouts.app')

@section('title', 'แก้ไขตารางสอน')

@section('content')
<div class="max-w-xl">
    <div class="pb-6 border-b border-[#E5E5E7] mb-8">
        <p class="text-xs font-semibold text-[#FF67A4]">จัดตารางสอน · {{ $assignment->academicTerm?->name }}</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-[#111111]">แก้ไขรายวิชาในห้องเรียน</h1>
    </div>

    <form method="POST" action="{{ route('admin.assignments.update', $assignment) }}" class="border border-[#E5E5E7] bg-white rounded-xl overflow-hidden shadow-2xs p-6 space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label for="class" class="block text-xs font-semibold text-[#111111] mb-1.5">ห้องเรียน</label>
            <select id="class" name="class" required class="w-full px-3.5 py-2.5 border border-[#E5E5E7] rounded-lg bg-white text-sm tabular-nums">
                @foreach ($classes as $room)
                    <option value="{{ $room }}" {{ old('class', $assignment->class) === $room ? 'selected' : '' }}>ม.{{ $room }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="subject_id" class="block text-xs font-semibold text-[#111111] mb-1.5">รายวิชา</label>
            <select id="subject_id" name="subject_id" required class="w-full px-3.5 py-2.5 border border-[#E5E5E7] rounded-lg bg-white text-sm">
                @foreach ($subjects as $subject)
                    <option value="{{ $subject->id }}" {{ old('subject_id', $assignment->subject_id) == $subject->id ? 'selected' : '' }}>
                        [{{ $subject->subject_code }}] {{ $subject->subject_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="teacher_id" class="block text-xs font-semibold text-[#111111] mb-1.5">ครูผู้สอน</label>
            <select id="teacher_id" name="teacher_id" required class="w-full px-3.5 py-2.5 border border-[#E5E5E7] rounded-lg bg-white text-sm">
                @foreach ($teachers as $teacher)
                    <option value="{{ $teacher->id }}" {{ old('teacher_id', $assignment->teacher_id) == $teacher->id ? 'selected' : '' }}>
                        {{ $teacher->full_name }} ({{ $teacher->first_pass_id }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="pt-2 flex items-center gap-3">
            <button type="submit" class="px-6 py-2.5 bg-[#FF67A4] text-white rounded-lg text-sm font-semibold hover:bg-[#E54B8B] cursor-pointer">
                บันทึกการแก้ไข
            </button>
            <a href="{{ route('admin.assignments.index', ['term_id' => $assignment->academic_term_id]) }}" class="px-5 py-2.5 border border-[#E5E5E7] rounded-lg text-sm text-[#111111] hover:border-[#111111]">
                ยกเลิก
            </a>
        </div>
    </form>
</div>
@endsection
