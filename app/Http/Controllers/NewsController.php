<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        $news = \App\Models\News::with(['category', 'user'])->latest()->paginate(9);
        return view('news.index', compact('news'));
    }

    public function show($slug)
    {
        $news = \App\Models\News::where('slug', $slug)->with(['category', 'user', 'tags'])->firstOrFail();
        return view('news.show', compact('news'));
    }

    public function category($slug)
    {
        $category = \App\Models\Category::where('slug', $slug)->firstOrFail();
        $news = $category->news()->with(['user'])->latest()->paginate(9);
        return view('news.index', compact('news', 'category'));
    }
}
