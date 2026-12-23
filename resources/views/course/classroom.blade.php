@extends('layouts.app')

@section('title', $order->product->title . ' — Ruang Belajar HAA Edu')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <!-- Header Info Peserta & Masa Aktif -->
    <div class="bg-white border border-slate-200 rounded-2xl p-5 mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="text-xs font-bold text-blue-700 uppercase tracking-wide">Ruang Belajar Aktif</span>
            <h1 class="text-lg sm:text-xl font-extrabold text-slate-900">{{ $order->product->title }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Peserta: <strong>{{ $order->buyer_name }}</strong> ({{ $order->invoice_code }})
            </p>
        </div>

        <div class="flex items-center gap-3">
            <div class="text-right">
                <span class="text-[11px] text-slate-400 block">Masa Aktif Akses</span>
                @if($order->access_expires_at)
                    <span class="text-xs font-bold text-amber-700 bg-amber-50 border border-amber-200 px-2.5 py-1 rounded-md inline-block">
                        s.d. {{ $order->access_expires_at->format('d M Y, H:i') }} WIB
                    </span>
                @else
                    <span class="text-xs font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-md inline-block">
                        Akses Selamanya
                    </span>
                @endif
            </div>

            <form action="{{ route('course.logout') }}" method="POST">
                @csrf
                <button type="submit" class="text-xs font-semibold text-red-600 bg-red-50 hover:bg-red-100 px-3 py-2 rounded-lg">
                    Keluar
                </button>
            </form>
        </div>
    </div>

    @if($lessons->isEmpty())
        <div class="bg-white border border-slate-200 rounded-2xl p-10 text-center text-slate-500">
            Materi pembelajaran sedang disiapkan oleh pengajar.
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Sidebar Daftar Bab -->
            <aside class="lg:col-span-4 space-y-2">
                <div class="bg-white border border-slate-200 rounded-2xl p-4">
                    <h2 class="text-sm font-extrabold text-slate-800 mb-3 px-1">Daftar Materi & Tryout</h2>
                    <div class="space-y-1.5">
                        @foreach($lessons as $index => $lesson)
                            @php $isCurrent = $activeLesson && $activeLesson->id === $lesson->id; @endphp
                            <a href="{{ route('course.classroom', ['bab' => $lesson->id]) }}"
                               class="block p-3 rounded-xl border text-sm transition {{ $isCurrent ? 'bg-blue-700 text-white border-blue-700 font-semibold' : 'bg-slate-50 hover:bg-slate-100 text-slate-700 border-slate-200' }}">
                                <div class="flex items-start gap-2.5">
                                    <span class="text-xs px-2 py-0.5 rounded {{ $isCurrent ? 'bg-blue-600 text-white' : 'bg-white text-slate-600 border border-slate-200' }}">
                                        {{ $index + 1 }}
                                    </span>
                                    <div class="flex-1">
                                        <span>{{ $lesson->title }}</span>
                                        <div class="flex gap-2 mt-1 text-[11px] {{ $isCurrent ? 'text-blue-100' : 'text-slate-400' }}">
                                            @if($lesson->video_url) <span>Video</span> @endif
                                            @if($lesson->tryout_file) <span>Web Tryout</span> @endif
                                        </div>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </aside>

            <!-- Area Utama Video / Tryout / Materi -->
            <section class="lg:col-span-8 space-y-6">
                @if($activeLesson)
                    <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6">
                        <h2 class="text-xl font-extrabold text-slate-900 mb-4">{{ $activeLesson->title }}</h2>

                        <!-- 1. Pemutar Video YouTube Unlisted -->
                        @if($activeLesson->embed_video_url)
                            <div class="aspect-video w-full rounded-xl overflow-hidden bg-slate-900 mb-6 border border-slate-200">
                                <iframe class="w-full h-full"
                                        src="{{ $activeLesson->embed_video_url }}"
                                        title="{{ $activeLesson->title }}"
                                        frameborder="0"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                        allowfullscreen></iframe>
                            </div>
                        @endif

                        <!-- 2. Penjelasan Materi Teks -->
                        @if($activeLesson->content)
                            <div class="prose prose-sm max-w-none text-slate-700 whitespace-pre-line leading-relaxed mb-6">
                                {{ $activeLesson->content }}
                            </div>
                        @endif

                        <!-- 3. Web Tryout HTML Interaktif -->
                        @if($activeLesson->tryout_file)
                            <div class="border-t border-slate-200 pt-6">
                                <div class="flex items-center justify-between mb-3">
                                    <h3 class="text-sm font-extrabold text-slate-800">Simulasi Web Tryout</h3>
                                    <a href="{{ route('course.tryout', $activeLesson) }}" target="_blank"
                                       class="text-xs font-semibold text-blue-700 hover:underline">
                                        Buka Layar Penuh &nearr;
                                    </a>
                                </div>
                                <div class="w-full h-[650px] rounded-xl overflow-hidden border border-slate-300 bg-white">
                                    <iframe src="{{ route('course.tryout', $activeLesson) }}"
                                            class="w-full h-full border-0"
                                            title="Tryout {{ $activeLesson->title }}"></iframe>
                                </div>
                            </div>
                        @endif
                    </div>
                @endif
            </section>
        </div>
    @endif
</div>
@endsection
