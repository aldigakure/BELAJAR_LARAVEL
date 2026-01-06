@extends('layouts.front')

@section('content')
    <!-- Hero Section -->
    <div class="relative bg-gray-900 overflow-hidden">
        <div class="absolute inset-0">
            <img src="https://picsum.photos/id/43/1600/900" class="w-full h-full object-cover opacity-40" alt="Hero Background">
            <div class="absolute inset-0 bg-gradient-to-r from-gray-900 via-gray-900/80 to-transparent"></div>
        </div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 lg:py-32">
            <div class="lg:w-2/3">
                <h1 class="text-4xl font-extrabold tracking-tight text-white sm:text-5xl md:text-6xl mb-6">
                    Berita Terkini & <br><span class="text-indigo-400">Terpercaya</span>
                </h1>
                <p class="text-xl text-gray-300 max-w-2xl mb-10 leading-relaxed">
                    Dapatkan informasi terbaru dari berbagai kategori pilihan. Kami menyajikan berita yang akurat dan berimbang untuk Anda.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('news.index') }}" class="inline-flex items-center px-8 py-3 rounded-full text-base font-medium bg-indigo-600 text-white hover:bg-indigo-700 transition shadow-lg hover:shadow-indigo-500/30">
                        Jelajahi Berita
                    </a>
                    <a href="#latest-news" class="inline-flex items-center px-8 py-3 rounded-full text-base font-medium bg-white/10 text-white hover:bg-white/20 backdrop-blur-sm transition border border-white/20">
                        Baca Terbaru
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Latest News Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-2xl font-bold text-gray-900">Berita Terbaru</h2>
            <a href="{{ route('news.index') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">Lihat Semua &rarr;</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($news as $item)
                <article class="bg-white rounded-xl shadow-sm hover:shadow-md transition overflow-hidden border border-gray-100 flex flex-col h-full">
                    @if($item->image)
                        <img src="{{ Str::startsWith($item->image, 'http') ? $item->image : Storage::url($item->image) }}" alt="{{ $item->title }}" class="h-48 w-full object-cover">
                    @else
                        <div class="h-48 w-full bg-gray-200 flex items-center justify-center text-gray-400">
                            <span class="text-3xl">📷</span>
                        </div>
                    @endif
                    
                    <div class="p-6 flex flex-col flex-grow">
                        <div class="flex items-center text-xs text-gray-500 mb-3">
                            <span class="bg-indigo-100 text-indigo-800 px-2 py-1 rounded-full font-medium">
                                {{ $item->category->name }}
                            </span>
                            <span class="mx-2">&bull;</span>
                            <span>{{ $item->published_at->format('d M Y') }}</span>
                        </div>
                        
                        <h3 class="text-xl font-bold text-gray-900 mb-2 line-clamp-2">
                            <a href="{{ route('news.show', $item->slug) }}" class="hover:text-indigo-600 transition">
                                {{ $item->title }}
                            </a>
                        </h3>
                        
                        <p class="text-gray-600 text-sm mb-4 flex-grow line-clamp-3">
                            {{ Str::limit(strip_tags($item->content), 100) }}
                        </p>
                        
                        <div class="flex items-center mt-auto pt-4 border-t border-gray-50">
                            <div class="flex items-center">
                                @if($item->user->photo)
                                    <img src="{{ Storage::url($item->user->photo) }}" alt="" class="h-8 w-8 rounded-full">
                                @else
                                    <div class="h-8 w-8 rounded-full bg-gray-300"></div>
                                @endif
                                <span class="ml-2 text-sm font-medium text-gray-900">{{ $item->user->name }}</span>
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
@endsection
