@extends('layouts.teacher')
@section('title', 'Gradebook - VLK')
@section('teacher-content')
<section class="py-[2rem]" x-data="{
    classId: '',
    schoolYear: '',
    loading: false,
    rows: [],
    cols: [],
    async loadGradebook(){
        if(!this.classId){ this.rows=[]; this.cols=[]; return; }
        this.loading = true;
        try {
            const url = '{{ url('get-class-tab-content') }}?class_id=' + this.classId + '&school_year=' + this.schoolYear + '&tab=grade-book';
            const res = await fetch(url, { headers: { 'Accept': 'text/html' }});
            const html = await res.text();
            document.getElementById('gradebook-html').innerHTML = html;
        } catch(e) { console.error(e); }
        this.loading = false;
    },
    exportCsv(){
        if(!this.classId) return;
        window.location.href = '{{ url('export-grade-book') }}/' + this.classId;
    }
}">
    <div class="max-w-[1380px] mx-auto px-[15px]">
        <div class="flex flex-wrap items-center justify-between mb-[1rem]">
            <h1 style="font-size:28px;font-weight:700;color:#262626;">Gradebook</h1>
            <div class="flex gap-[8px]">
                <select x-model="classId" @change="loadGradebook()" class="p-[8px] rounded" style="background:#F1F9FF;border:1px solid #22C284;min-width:200px;">
                    <option value="">Select a class</option>
                    @foreach($classes as $c)
                        <option value="{{ $c['id'] }}">{{ $c['class_name'] ?? $c['name'] ?? 'Class '.$c['id'] }}</option>
                    @endforeach
                </select>
                @if(!empty($school_year_periods))
                <select x-model="schoolYear" @change="loadGradebook()" class="p-[8px] rounded" style="background:#F1F9FF;border:1px solid #22C284;">
                    <option value="">All school years</option>
                    @foreach($school_year_periods as $p)
                        <option value="{{ $p['year'] }}">{{ $p['school_year_period'] }}</option>
                    @endforeach
                </select>
                @endif
                <button @click="exportCsv()" :disabled="!classId" style="background:#22C284;color:#fff;padding:8px 16px;border-radius:4px;font-weight:700;border:0;cursor:pointer;">Export Excel</button>
            </div>
        </div>

        <div class="bg-white rounded shadow p-[1rem] overflow-x-auto" style="min-height:300px;">
            <div x-show="loading" class="text-center py-[2rem]">
                <div class="inline-block w-[28px] h-[28px] border-[3px] border-[#22C284] border-t-transparent rounded-full animate-spin"></div>
            </div>
            <div x-show="!classId && !loading" class="text-center py-[2rem]" style="color:#888;">
                Select a class to view the gradebook.
            </div>
            <div id="gradebook-html"></div>
        </div>
    </div>
</section>
@endsection
