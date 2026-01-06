<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalNews = \App\Models\News::count();
        $userNews = \App\Models\News::where('user_id', auth()->id())->count();
        return view('admin.dashboard', compact('totalNews', 'userNews'));
    }
}
