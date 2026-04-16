@extends('layouts.admin')

@section('content')
<div class="mb-12">
    <h1 class="text-3xl font-bold tracking-tight mb-2">Pusat Bantuan (FAQ)</h1>
    <p class="text-gray-500">Kelola pertanyaan yang sering diajukan kepada Dream Drive.</p>
</div>

<div class="space-y-6">
    @foreach($faqs as $faq)
        <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
            <div class="flex justify-between items-start mb-4">
                <h3 class="text-lg font-bold">{{ $faq->question }}</h3>
                <span class="text-[10px] font-black text-gray-300 uppercase tracking-widest">Order: {{ $faq->sort_order }}</span>
            </div>
            <p class="text-gray-600 text-sm leading-relaxed">{{ $faq->answer }}</p>
        </div>
    @endforeach
</div>
@endsection
