<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $news = \App\Models\News::with(['category', 'user'])->latest()->take(6)->get();
        return view('home', compact('news'));
    }
}
