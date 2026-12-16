{{-- Clean Evaluation Summary Panel for Teacher & Admin views --}}
<div class="flex flex-wrap items-center justify-between gap-4 rounded-xl bg-[#F7F7F8] border border-[#E5E5E7] px-5 py-4">
    <div class="flex flex-wrap items-center gap-6 sm:gap-10">
        <div>
            <div class="text-xs text-[#52525B]">คะแนนเฉลี่ยรวม</div>
            <div class="text-2xl sm:text-3xl font-bold text-[#FF67A4] tabular-nums">
                {{ number_format($summary['overall_average'], 2) }} <span class="text-xs font-normal text-[#52525B]">/ 5.00</span>
            </div>
        </div>
        <div>
            <div class="text-xs text-[#52525B]">นักเรียนที่ประเมิน</div>
            <div class="text-2xl sm:text-3xl font-bold text-[#111111] tabular-nums">{{ $summary['total_evaluations'] }}</div>
        </div>
        <div>
            <div class="text-xs text-[#52525B]">ข้อเสนอแนะ</div>
            <div class="text-2xl sm:text-3xl font-bold text-[#111111] tabular-nums">{{ $summary['comments']->count() }}</div>
        </div>
    </div>

    @if (isset($exportUrl) && $summary['total_evaluations'] > 0)
        <a href="{{ $exportUrl }}"
           class="inline-flex items-center gap-2 px-4 py-2 bg-[#111111] text-white rounded-lg text-xs font-semibold hover:bg-[#FF67A4] transition-colors">
            <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M10 3v10m0 0l-4-4m4 4l4-4M4 16h12"/></svg>
            ดาวน์โหลด CSV
        </a>
    @endif
</div>

@if ($summary['total_evaluations'] === 0)
    <div class="rounded-xl border border-[#E5E5E7] bg-[#F7F7F8] p-10 text-center text-sm text-[#52525B]">
        ยังไม่มีข้อมูลผลการประเมินสำหรับรายวิชานี้ในภาคเรียนที่เลือก
    </div>
@else
    <div class="inline-flex items-center border border-[#E5E5E7] rounded-lg overflow-hidden" data-tab-group>
        <button type="button"
                data-tab-target="tab-scores"
                aria-selected="true"
                class="px-4 sm:px-5 py-2 text-xs font-semibold bg-[#111111] text-white border-r border-[#E5E5E7] cursor-pointer transition-colors">
            สรุปคะแนนรายข้อ ({{ count($summary['questions']) }})
        </button>
        <button type="button"
                data-tab-target="tab-comments"
                aria-selected="false"
                class="px-4 sm:px-5 py-2 text-xs font-semibold bg-white text-[#111111] cursor-pointer transition-colors">
            ข้อเสนอแนะ ({{ $summary['comments']->count() }})
        </button>
    </div>

    {{-- Tab 1: Score Breakdown --}}
    <div id="tab-scores" class="rounded-xl border border-[#E5E5E7] overflow-x-auto">
        <table class="w-full min-w-[640px] text-left border-collapse">
            <thead>
                <tr class="border-b border-[#E5E5E7] bg-[#F7F7F8] text-xs font-semibold text-[#52525B]">
                    <th class="py-3 px-4 w-12 text-center">ข้อ</th>
                    <th class="py-3 px-4">ข้อคำถาม</th>
                    <th class="py-3 px-2 text-center w-11">1</th>
                    <th class="py-3 px-2 text-center w-11">2</th>
                    <th class="py-3 px-2 text-center w-11">3</th>
                    <th class="py-3 px-2 text-center w-11">4</th>
                    <th class="py-3 px-2 text-center w-11">5</th>
                    <th class="py-3 px-4 w-36 hidden md:table-cell">สัดส่วน</th>
                    <th class="py-3 px-4 text-right w-20">เฉลี่ย</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E5E5E7] text-sm">
                @foreach ($summary['questions'] as $idx => $q)
                    @php
                        $pct = min(100, (int) round(($q['average'] / 5) * 100));
                    @endphp
                    <tr class="hover:bg-[#F7F7F8]">
                        <td class="py-3.5 px-4 text-center text-xs font-bold text-[#FF67A4] tabular-nums">{{ $idx + 1 }}</td>
                        <td class="py-3.5 px-4 text-[#111111]">{{ $q['question'] }}</td>
                        @for ($s = 1; $s <= 5; $s++)
                            <td class="py-3.5 px-2 text-center tabular-nums {{ $q['scores'][$s] > 0 ? 'font-semibold text-[#111111]' : 'text-[#A1A1AA]' }}">
                                {{ $q['scores'][$s] }}
                            </td>
                        @endfor
                        <td class="py-3.5 px-4 hidden md:table-cell">
                            <div class="w-full h-2 rounded-full overflow-hidden bg-[#F7F7F8] border border-[#E5E5E7]">
                                <div class="h-full bg-[#111111] rounded-full" style="width: {{ $pct }}%"></div>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-right font-bold text-[#111111] tabular-nums">
                            {{ number_format($q['average'], 2) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Tab 2: Anonymous Student Comments --}}
    <div id="tab-comments" class="hidden rounded-xl border border-[#E5E5E7] overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#E5E5E7] bg-[#F7F7F8] text-xs font-semibold text-[#52525B]">
                    <th class="py-3 px-5 w-16 text-center">ลำดับ</th>
                    <th class="py-3 px-4">ข้อเสนอแนะจากนักเรียน (ไม่ระบุตัวตน)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E5E5E7] text-sm">
                @forelse ($summary['comments'] as $idx => $comment)
                    <tr class="hover:bg-[#F7F7F8]">
                        <td class="py-3.5 px-5 text-center text-xs font-semibold text-[#52525B] tabular-nums">{{ $idx + 1 }}</td>
                        <td class="py-3.5 px-4 text-[#111111] whitespace-pre-line">{{ $comment->content }}</td>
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
