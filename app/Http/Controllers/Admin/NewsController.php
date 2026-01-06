<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $news = \App\Models\News::where('user_id', auth()->id())->with('category')->latest()->paginate(10);
        return view('admin.news.index', compact('news'));
    }

    public function create()
    {
        $categories = \App\Models\Category::all();
        $tags = \App\Models\Tag::all();
        return view('admin.news.create', compact('categories', 'tags'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'content' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'tags' => 'array',
            'tags.*' => 'exists:tags,id',
        ]);

        $data = $request->only(['title', 'category_id', 'content']);
        $data['slug'] = \Illuminate\Support\Str::slug($request->title) . '-' . uniqid();
        $data['user_id'] = auth()->id();
        $data['published_at'] = now();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('news', 'public');
        }

        $news = \App\Models\News::create($data);
        
        if ($request->has('tags')) {
            $news->tags()->attach($request->tags);
        }

        return redirect()->route('admin.news.index')->with('success', 'News created successfully.');
    }

    public function show(string $id)
    {
        // Not used
    }

    public function edit(\App\Models\News $news)
    {
        if ($news->user_id !== auth()->id()) {
            abort(403);
        }
        $categories = \App\Models\Category::all();
        $tags = \App\Models\Tag::all();
        return view('admin.news.edit', compact('news', 'categories', 'tags'));
    }

    public function update(Request $request, \App\Models\News $news)
    {
        if ($news->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'content' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'tags' => 'array',
            'tags.*' => 'exists:tags,id',
        ]);

        $data = $request->only(['title', 'category_id', 'content']);
        $data['slug'] = \Illuminate\Support\Str::slug($request->title) . '-' . $news->id;

        if ($request->hasFile('image')) {
            if ($news->image) {
                \Illuminate\Support\Facades\Storage::delete($news->image);
            }
            $data['image'] = $request->file('image')->store('news', 'public');
        }

        $news->update($data);

        if ($request->has('tags')) {
            $news->tags()->sync($request->tags);
        }

        return redirect()->route('admin.news.index')->with('success', 'News updated successfully.');
    }

    public function destroy(\App\Models\News $news)
    {
        if ($news->user_id !== auth()->id()) {
            abort(403);
        }
        
        if ($news->image) {
            \Illuminate\Support\Facades\Storage::delete($news->image);
        }
        
        $news->delete();
        return redirect()->route('admin.news.index')->with('success', 'News deleted successfully.');
    }
}
