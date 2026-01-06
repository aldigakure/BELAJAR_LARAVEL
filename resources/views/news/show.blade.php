@extends('layouts.front')

@section('content')
    <div class="bg-white py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Breadcrumb -->
            <nav class="flex mb-8 text-sm text-gray-500">
                <a href="{{ route('home') }}" class="hover:text-indigo-600">Beranda</a>
                <span class="mx-2">/</span>
                <a href="{{ route('news.index') }}" class="hover:text-indigo-600">Berita</a>
                <span class="mx-2">/</span>
                <span class="text-gray-900">{{ Str::limit($news->title, 20) }}</span>
            </nav>

            <article>
                <!-- Header -->
                <header class="mb-8">
                    <div class="flex items-center space-x-2 text-sm text-gray-500 mb-4">
                        <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full font-medium">
                            {{ $news->category->name }}
                        </span>
                        <span>&bull;</span>
                        <time datetime="{{ $news->published_at }}">{{ $news->published_at->format('d F Y, H:i') }}</time>
                    </div>
                
                    <h1 class="text-4xl font-extrabold text-gray-900 leading-tight mb-4">
                        {{ $news->title }}
                    </h1>

                    <div class="flex items-center border-b border-gray-100 pb-8">
                        @if($news->user->photo)
                            <img src="{{ Storage::url($news->user->photo) }}" alt="" class="h-10 w-10 rounded-full">
                        @else
                            <div class="h-10 w-10 rounded-full bg-gray-300"></div>
                        @endif
                        <div class="ml-4">
                            <span class="block font-medium text-gray-900">Oleh {{ $news->user->name }}</span>
                            @if($news->user->bio)
                                <span class="block text-sm text-gray-500">{{ $news->user->bio }}</span>
                            @endif
                        </div>
                    </div>
                </header>

                <!-- Featured Image -->
                @if($news->image)
                    <div class="mb-10 rounded-xl overflow-hidden shadow-lg">
                        <img src="{{ Str::startsWith($news->image, 'http') ? $news->image : Storage::url($news->image) }}" alt="{{ $news->title }}" class="w-full object-cover">
                    </div>
                @endif

                <!-- Content -->
                <div class="prose prose-lg max-w-none text-gray-700 mb-12">
                    {!! nl2br(e($news->content)) !!}
                </div>

                <!-- Tags -->
                @if($news->tags->count() > 0)
                    <div class="border-t border-gray-100 pt-8">
                        <h4 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">Tags</h4>
                        <div class="flex flex-wrap gap-2">
                            @foreach($news->tags as $tag)
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-md text-sm">
                                    #{{ $tag->name }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </article>

        </div>
    </div>
@endsection
