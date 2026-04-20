@extends('layouts.student')
@section('title', 'Dashboard - VLK')
@section('student-content')
<section class="py-[2rem]" x-data="{ tab: 'due' }">
    <div class="max-w-[1200px] mx-auto px-[15px]">
        <div class="flex items-end justify-between flex-wrap gap-[1rem] mb-[1.5rem]">
            <div>
                <h1 style="font-size:28px;font-weight:700;color:#262626;margin:0;">Welcome back, {{ Auth::user()->first_name }}!</h1>
                <p style="color:#666;margin:4px 0 0;">Here are your assignments.</p>
            </div>
            <a href="{{ url('student/find-class') }}" style="background:#22C284;color:#fff;padding:10px 20px;border-radius:6px;font-weight:700;text-decoration:none;">+ Join Class</a>
        </div>

        <div class="flex gap-[4px] border-b mb-[1.5rem]" style="border-color:#e5e5e5;">
            @php
                $tabs = [
                    'due' => ['Due', count($due)],
                    'noDue' => ['No Due Date', count($noDue)],
                    'completed' => ['Completed', count($completed)],
                ];
            @endphp
            @foreach($tabs as $k => [$label, $count])
                <button type="button" @click="tab='{{ $k }}'"
                        :style="tab==='{{ $k }}' ? 'color:#22C284;border-bottom:3px solid #22C284;' : 'color:#666;border-bottom:3px solid transparent;'"
                        style="background:transparent;border:0;padding:10px 20px;font-weight:700;font-size:15px;cursor:pointer;">
                    {{ $label }} <span style="background:#F2F2F1;color:#262626;padding:2px 8px;border-radius:10px;font-size:12px;margin-left:4px;">{{ $count }}</span>
                </button>
            @endforeach
        </div>

        @foreach(['due', 'noDue', 'completed'] as $tabKey)
            <div x-show="tab==='{{ $tabKey }}'" x-transition>
                @php $items = $tabKey === 'due' ? $due : ($tabKey === 'noDue' ? $noDue : $completed); @endphp

                @if(empty($items))
                    <div class="text-center py-[4rem]" style="color:#888;">
                        <i class="fa fa-inbox" style="font-size:48px;color:#ddd;"></i>
                        <p class="mt-[1rem]" style="font-size:16px;">No assignments here.</p>
                    </div>
                @else
                    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-[1.25rem]">
                        @foreach($items as $a)
                            <div class="bg-white rounded shadow overflow-hidden flex flex-col">
                                <div style="background:#000;aspect-ratio:16/9;position:relative;">
                                    @if($a['thumbnail'])
                                        <img loading="lazy" src="{{ $a['thumbnail'] }}" alt="" class="w-full h-full" style="object-fit:cover;">
                                    @endif
                                    @if($a['status'] === 'completed')
                                        <div style="position:absolute;top:8px;right:8px;background:#22C284;color:#fff;padding:4px 10px;border-radius:12px;font-size:12px;font-weight:700;">Completed</div>
                                    @endif
                                </div>
                                <div class="p-[1rem] flex flex-col flex-1">
                                    <h3 style="font-size:15px;font-weight:700;color:#262626;margin:0 0 6px;line-height:1.3;">{{ \Illuminate\Support\Str::limit($a['title'], 60) }}</h3>
                                    <p style="font-size:12px;color:#666;margin:0 0 8px;"><i class="fa fa-users" style="margin-right:4px;"></i>{{ $a['class_name'] }}</p>
                                    @if(!empty($a['due_date']))
                                        <p style="font-size:12px;color:#c84a4a;margin:0 0 8px;"><i class="fa fa-clock-o" style="margin-right:4px;"></i>Due {{ \Carbon\Carbon::parse($a['due_date'])->format('M d, Y') }}</p>
                                    @endif

                                    <div class="mt-auto flex gap-[6px] pt-[8px]">
                                        @if($a['status'] === 'completed')
                                            <a href="{{ url('student/results/'.$a['assigned_id']) }}" class="flex-1 text-center" style="background:#F2F2F1;color:#262626;padding:8px;border-radius:4px;font-weight:700;font-size:13px;text-decoration:none;">View Results</a>
                                        @else
                                            <a href="{{ url('student/assignment/'.$a['video_id'].'/'.$a['assigned_id']) }}"
                                               class="flex-1 text-center" style="background:#22C284;color:#fff;padding:8px;border-radius:4px;font-weight:700;font-size:13px;text-decoration:none;">{{ $a['status'] ? 'Continue' : 'Start' }}</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</section>
@endsection
