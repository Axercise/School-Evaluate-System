@extends('layouts.app')

@section('title', 'นำเข้าผู้ใช้งานผ่าน CSV')

@section('content')
<div class="max-w-2xl">
    <div class="mb-4">
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-[#52525B] hover:text-[#111111]">
            <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12.5 15L7.5 10L12.5 5"/></svg>
            กลับหน้าผู้ใช้งาน
        </a>
    </div>

    <div class="pb-6 border-b border-[#E5E5E7] mb-8">
        <p class="text-xs font-semibold text-[#FF67A4]">นำเข้าข้อมูลจำนวนมาก</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-[#111111]">นำเข้าผู้ใช้งานด้วยไฟล์ CSV</h1>
        <p class="mt-1 text-sm text-[#52525B]">รองรับการนำเข้านักเรียนและครูพร้อมกันทีละหลายพันรายชื่อ โดยระบบจะเข้ารหัสรหัสผ่านด้วย bcrypt และปกปิดเลขบัตรประชาชนอัตโนมัติ</p>
    </div>

    <div class="border border-[#E5E5E7] bg-[#F7F7F8] rounded-xl p-5 mb-6 space-y-3">
        <div class="flex items-center justify-between gap-4 flex-wrap">
            <div class="text-xs font-semibold text-[#111111]">รูปแบบคอลัมน์ CSV (UTF-8)</div>
            <a href="{{ route('admin.users.import.template') }}"
               class="px-3.5 py-1.5 bg-[#111111] text-white rounded-lg text-xs font-semibold hover:bg-[#FF67A4]">
                ดาวน์โหลดไฟล์ตัวอย่าง (.csv)
            </a>
        </div>
        <code class="block bg-white border border-[#E5E5E7] p-3 text-xs text-[#111111] overflow-x-auto">
            prefix,firstname,lastname,class,no,first_pass_id,citizen_id,role
        </code>
        <p class="text-xs text-[#52525B]">
            ค่า <code>role</code> รองรับ <code>student</code>, <code>teacher</code>, <code>admin</code> (สำหรับครูและผู้ดูแลให้เว้นว่างคอลัมน์ <code>class</code> และ <code>no</code>)
        </p>
    </div>

    @if (session('import_skipped') && count(session('import_skipped')) > 0)
        <div class="mb-6 border-l-4 border-[#DC2626] rounded-r-lg bg-[#F7F7F8] p-4 text-xs">
            <p class="font-semibold text-[#DC2626] mb-2">รายการที่ข้ามไป ({{ count(session('import_skipped')) }} แถว):</p>
            <ul class="list-disc list-inside space-y-1 text-[#52525B] max-h-48 overflow-y-auto">
                @foreach (session('import_skipped') as $msg)
                    <li>{{ $msg }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.users.import.store') }}" enctype="multipart/form-data" class="border border-[#E5E5E7] bg-white rounded-xl overflow-hidden shadow-2xs p-6 space-y-5">
        @csrf

        <div>
            <label for="csv_file" class="block text-xs font-semibold text-[#111111] mb-2">เลือกไฟล์ CSV (สูงสุด 5MB)</label>
            <input id="csv_file" name="csv_file" type="file" accept=".csv,.txt" required
                   class="w-full text-sm border border-[#E5E5E7] p-2.5 bg-white file:mr-4 file:py-1.5 file:px-4 file:border-0 file:bg-[#111111] file:text-white file:text-xs file:font-semibold hover:file:bg-[#FF67A4]">
        </div>

        <button type="submit" class="px-6 py-2.5 bg-[#FF67A4] text-white rounded-lg text-sm font-semibold hover:bg-[#E54B8B] cursor-pointer">
            เริ่มนำเข้าข้อมูล
        </button>
    </form>
</div>
@endsection
