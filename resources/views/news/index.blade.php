@extends('layouts.front')

@section('content')
    <div class="bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            @if(isset($category))
                <div class="mb-8 text-center">
                    <span class="text-indigo-600 font-semibold tracking-wide uppercase text-sm">Kategori</span>
                    <h1 class="text-3xl font-bold text-gray-900 mt-2">{{ $category->name }}</h1>
                </div>
            @else
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900">Semua Berita</h1>
                </div>
            @endif

            <!-- Categories Filter -->
            <div class="flex flex-wrap gap-2 mb-8">
                <a href="{{ route('news.index') }}" class="px-4 py-2 rounded-full text-sm font-medium {{ !isset($category) ? 'bg-indigo-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-100' }}">
                    Semua
                </a>
                @foreach(\App\Models\Category::all() as $cat)
                    <a href="{{ route('news.category', $cat->slug) }}" class="px-4 py-2 rounded-full text-sm font-medium {{ isset($category) && $category->id == $cat->id ? 'bg-indigo-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-100' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($news as $item)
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
                @empty
                    <div class="col-span-3 text-center py-12 text-gray-500">
                        Belum ada berita di kategori ini.
                    </div>
                @endforelse
            </div>
            
            <div class="mt-8">
                {{ $news->links() }}
            </div>
        </div>
    </div>
@endsection
