{{-- Reusable Swiss Evaluation Summary Panel for Teacher & Admin views --}}
<div class="grid grid-cols-1 sm:grid-cols-3 border border-[#E5E5E7] bg-white rounded-xl overflow-hidden shadow-2xs mb-8">
    <div class="p-6 border-b sm:border-b-0 sm:border-r border-[#E5E5E7]">
        <div class="text-xs text-[#52525B]">คะแนนเฉลี่ยรวม</div>
        <div class="mt-2 flex items-baseline gap-2 tabular-nums">
            <span class="text-5xl font-bold tracking-tight text-[#FF67A4]">{{ number_format($summary['overall_average'], 2) }}</span>
            <span class="text-sm text-[#52525B]">/ 5.00</span>
        </div>
    </div>
    <div class="p-6 border-b sm:border-b-0 sm:border-r border-[#E5E5E7]">
        <div class="text-xs text-[#52525B]">จำนวนนักเรียนที่ประเมิน</div>
        <div class="mt-2 text-5xl font-bold tracking-tight text-[#111111] tabular-nums">
            {{ $summary['total_evaluations'] }}
        </div>
    </div>
    <div class="p-6 flex flex-col justify-between bg-[#F7F7F8]">
        <div>
            <div class="text-xs text-[#52525B]">ข้อเสนอแนะทั้งหมด</div>
            <div class="mt-1 text-3xl font-bold text-[#111111] tabular-nums">{{ $summary['comments']->count() }}</div>
        </div>
        @if (isset($exportUrl) && $summary['total_evaluations'] > 0)
            <div class="mt-4">
                <a href="{{ $exportUrl }}"
                   class="inline-flex items-center gap-2 px-4 py-2 bg-[#111111] text-white rounded-lg text-xs font-semibold hover:bg-[#FF67A4] transition-colors">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M10 3v10m0 0l-4-4m4 4l4-4M4 16h12"/></svg>
                    ดาวน์โหลดรายงาน CSV
                </a>
            </div>
        @endif
    </div>
</div>

@if ($summary['total_evaluations'] === 0)
    <div class="border border-[#E5E5E7] bg-[#F7F7F8] rounded-xl p-12 text-center text-sm text-[#52525B]">
        ยังไม่มีข้อมูลผลการประเมินสำหรับรายวิชานี้ในภาคเรียนที่เลือก
    </div>
@else
    {{-- Single-click Tab Switcher --}}
    <div class="mb-4 inline-flex items-center border border-[#E5E5E7] rounded-lg overflow-hidden" data-tab-group>
        <button type="button"
                data-tab-target="tab-scores"
                aria-selected="true"
                class="px-5 py-2.5 text-xs font-semibold bg-[#111111] text-white border-r border-[#E5E5E7] cursor-pointer transition-colors">
            สรุปคะแนนรายข้อ ({{ count($summary['questions']) }})
        </button>
        <button type="button"
                data-tab-target="tab-comments"
                aria-selected="false"
                class="px-5 py-2.5 text-xs font-semibold bg-white text-[#111111] cursor-pointer transition-colors">
            ข้อเสนอแนะ ({{ $summary['comments']->count() }})
        </button>
    </div>

    {{-- Tab 1: Swiss Score Distribution Matrix --}}
    <div id="tab-scores" class="border border-[#E5E5E7] bg-white rounded-xl shadow-2xs overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#E5E5E7] bg-[#F7F7F8] text-xs font-semibold text-[#52525B]">
                    <th class="py-3.5 px-5 w-16">ข้อ</th>
                    <th class="py-3.5 px-4">ข้อคำถาม</th>
                    <th class="py-3.5 px-2 text-center w-14">1</th>
                    <th class="py-3.5 px-2 text-center w-14">2</th>
                    <th class="py-3.5 px-2 text-center w-14">3</th>
                    <th class="py-3.5 px-2 text-center w-14">4</th>
                    <th class="py-3.5 px-2 text-center w-14">5</th>
                    <th class="py-3.5 px-4 w-44">สัดส่วนคะแนน</th>
                    <th class="py-3.5 px-5 text-right w-28">ค่าเฉลี่ย</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E5E5E7] text-sm">
                @foreach ($summary['questions'] as $idx => $q)
                    @php
                        $pct = min(100, (int) round(($q['average'] / 5) * 100));
                    @endphp
                    <tr class="hover:bg-[#F7F7F8]">
                        <td class="py-4 px-5 text-xs font-bold text-[#FF67A4] tabular-nums">
                            {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}
                        </td>
                        <td class="py-4 px-4 text-[#111111]">{{ $q['question'] }}</td>
                        @for ($s = 1; $s <= 5; $s++)
                            <td class="py-4 px-2 text-center tabular-nums {{ $q['scores'][$s] > 0 ? 'font-semibold text-[#111111]' : 'text-[#A1A1AA]' }}">
                                {{ $q['scores'][$s] }}
                            </td>
                        @endfor
                        <td class="py-4 px-4">
                            <div class="w-full h-2.5 rounded-full overflow-hidden bg-[#F7F7F8] border border-[#E5E5E7]">
                                <div class="h-full bg-[#111111]" style="width: {{ $pct }}%"></div>
                            </div>
                        </td>
                        <td class="py-4 px-5 text-right font-bold text-[#111111] tabular-nums">
                            {{ number_format($q['average'], 2) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Tab 2: Anonymous Student Comments (Auto-escaped via Blade {{ }}) --}}
    <div id="tab-comments" class="hidden border border-[#E5E5E7] bg-white rounded-xl overflow-hidden shadow-2xs">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#E5E5E7] bg-[#F7F7F8] text-xs font-semibold text-[#52525B]">
                    <th class="py-3.5 px-5 w-20">ลำดับ</th>
                    <th class="py-3.5 px-4">ข้อเสนอแนะจากนักเรียน (ไม่ระบุตัวตน)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E5E5E7] text-sm">
                @forelse ($summary['comments'] as $idx => $comment)
                    <tr class="hover:bg-[#F7F7F8]">
                        <td class="py-4 px-5 text-xs font-bold text-[#52525B] tabular-nums">
                            {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}
                        </td>
                        <td class="py-4 px-4 text-[#111111] whitespace-pre-line">{{ $comment->content }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="py-8 px-6 text-center text-sm text-[#52525B]">ไม่มีข้อเสนอแนะเพิ่มเติม</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endif
