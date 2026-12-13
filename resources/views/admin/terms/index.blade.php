@extends('layouts.app')

@section('title', 'จัดการภาคเรียน')

@section('content')
<div class="pb-6 border-b border-[#E5E5E7] mb-8">
    <p class="text-xs font-semibold text-[#FF67A4]">ตั้งค่าระบบ</p>
    <h1 class="mt-1 text-2xl font-bold tracking-tight text-[#111111]">จัดการภาคเรียนและช่วงเวลาประเมิน</h1>
    <p class="mt-1 text-sm text-[#52525B]">สร้างภาคเรียนใหม่เพื่อเก็บประวัติการประเมินแยกตามเทอม และเปิด-ปิดการส่งแบบประเมินได้ตลอดเวลา</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    {{-- Add Term Form --}}
    <div class="lg:col-span-4">
        <form method="POST" action="{{ route('admin.terms.store') }}" class="border border-[#E5E5E7] bg-white rounded-xl overflow-hidden shadow-2xs p-6 space-y-4">
            @csrf
            <h2 class="text-sm font-bold text-[#111111] pb-3 border-b border-[#E5E5E7]">เพิ่มภาคเรียนใหม่</h2>

            <div>
                <label for="academic_year" class="block text-xs font-semibold text-[#111111] mb-1.5">ปีการศึกษา (พ.ศ.)</label>
                <input id="academic_year" name="academic_year" type="number" min="2500" max="2700"
                       value="{{ old('academic_year', 2569) }}" required
                       class="w-full px-3.5 py-2.5 border border-[#E5E5E7] rounded-lg text-sm tabular-nums focus:outline-none focus:border-[#FF67A4] focus:ring-2 focus:ring-[#FF67A4]/20">
            </div>

            <div>
                <label for="semester" class="block text-xs font-semibold text-[#111111] mb-1.5">ภาคเรียน</label>
                <select id="semester" name="semester" required class="w-full px-3.5 py-2.5 border border-[#E5E5E7] rounded-lg bg-white text-sm">
                    <option value="1" {{ old('semester') == '1' ? 'selected' : '' }}>ภาคเรียนที่ 1</option>
                    <option value="2" {{ old('semester') == '2' ? 'selected' : '' }}>ภาคเรียนที่ 2</option>
                </select>
            </div>

            <div>
                <label for="name" class="block text-xs font-semibold text-[#111111] mb-1.5">ชื่อแสดงผล (เว้นว่างเพื่อตั้งอัตโนมัติ)</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" placeholder="เช่น ภาคเรียนที่ 2/2569"
                       class="w-full px-3.5 py-2.5 border border-[#E5E5E7] rounded-lg text-sm focus:outline-none focus:border-[#FF67A4] focus:ring-2 focus:ring-[#FF67A4]/20">
            </div>

            <button type="submit" class="w-full py-2.5 bg-[#FF67A4] text-white rounded-lg text-sm font-semibold hover:bg-[#E54B8B] cursor-pointer">
                เพิ่มภาคเรียน
            </button>
        </form>
    </div>

    {{-- Terms Table --}}
    <div class="lg:col-span-8 border border-[#E5E5E7] bg-white rounded-xl shadow-2xs overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#E5E5E7] bg-[#F7F7F8] text-xs font-semibold text-[#52525B]">
                    <th class="py-3.5 px-5">ภาคเรียน</th>
                    <th class="py-3.5 px-3 text-center">ตารางสอน</th>
                    <th class="py-3.5 px-3 text-center">ผลประเมิน</th>
                    <th class="py-3.5 px-3 text-center">สถานะใช้งาน</th>
                    <th class="py-3.5 px-5 text-right">จัดการ</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E5E5E7] text-sm">
                @foreach ($terms as $term)
                    <tr class="hover:bg-[#F7F7F8]">
                        <td class="py-4 px-5">
                            <div class="font-bold text-[#111111]">{{ $term->name }}</div>
                            <div class="text-xs text-[#52525B] tabular-nums">ปีการศึกษา {{ $term->academic_year }} / เทอม {{ $term->semester }}</div>
                        </td>
                        <td class="py-4 px-3 text-center tabular-nums">{{ $term->student_subjects_count }}</td>
                        <td class="py-4 px-3 text-center tabular-nums">{{ $term->evaluations_count }}</td>
                        <td class="py-4 px-3 text-center">
                            <div class="flex flex-col items-center gap-1">
                                @if ($term->is_active)
                                    <span class="px-2.5 py-0.5 rounded-full bg-[#111111] text-white rounded-lg text-xs font-semibold">ภาคเรียนปัจจุบัน</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full border border-[#E5E5E7] text-xs text-[#52525B]">เก็บประวัติ</span>
                                @endif
                                <span class="text-xs {{ $term->evaluation_open ? 'text-[#111111] font-medium' : 'text-[#FF67A4]' }}">
                                    {{ $term->evaluation_open ? 'เปิดรับประเมิน' : 'ปิดรับประเมิน' }}
                                </span>
                            </div>
                        </td>
                        <td class="py-4 px-5 text-right">
                            <div class="inline-flex items-center gap-2 flex-wrap justify-end">
                                @if (! $term->is_active)
                                    <form method="POST" action="{{ route('admin.terms.activate', $term) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-3 py-1.5 bg-[#111111] text-white rounded-lg text-xs font-medium hover:bg-[#FF67A4] cursor-pointer">
                                            ตั้งเป็นปัจจุบัน
                                        </button>
                                    </form>
                                @endif

                                <form method="POST" action="{{ route('admin.terms.toggle-open', $term) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-3 py-1.5 border border-[#E5E5E7] rounded-lg text-xs font-medium text-[#111111] hover:border-[#111111] cursor-pointer">
                                        {{ $term->evaluation_open ? 'ปิดประเมิน' : 'เปิดประเมิน' }}
                                    </button>
                                </form>

                                @if (! $term->is_active)
                                    <form method="POST" action="{{ route('admin.terms.destroy', $term) }}" data-confirm="ลบ {{ $term->name }} และข้อมูลที่เชื่อมโยงทั้งหมดหรือไม่?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 border border-[#DC2626] rounded-lg text-xs font-medium text-[#DC2626] hover:bg-[#DC2626] hover:text-white cursor-pointer">
                                            ลบ
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
