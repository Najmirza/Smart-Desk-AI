<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class KnowledgeBaseController extends Controller
{
    public function index()
    {
        $articles = \App\Models\KnowledgeBaseArticle::with('author')->latest()->paginate(10);
        return view('admin.kb.index', compact('articles'));
    }

    public function create()
    {
        return view('admin.kb.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'required|string|max:255',
        ]);

        \App\Models\KnowledgeBaseArticle::create([
            'title' => $request->title,
            'slug' => \Illuminate\Support\Str::slug($request->title),
            'content' => $request->content,
            'category' => $request->category,
            'is_published' => $request->has('is_published'),
            'author_id' => auth()->id(),
        ]);

        return redirect()->route('admin.kb.index')->with('status', 'Article created successfully.');
    }

    public function edit($id)
    {
        $article = \App\Models\KnowledgeBaseArticle::findOrFail($id);
        return view('admin.kb.edit', compact('article'));
    }

    public function update(Request $request, $id)
    {
        $article = \App\Models\KnowledgeBaseArticle::findOrFail($id);
        
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'required|string|max:255',
        ]);

        $article->update([
            'title' => $request->title,
            'slug' => \Illuminate\Support\Str::slug($request->title),
            'content' => $request->content,
            'category' => $request->category,
            'is_published' => $request->has('is_published'),
        ]);

        return redirect()->route('admin.kb.index')->with('status', 'Article updated successfully.');
    }

    public function destroy($id)
    {
        $article = \App\Models\KnowledgeBaseArticle::findOrFail($id);
        $article->delete();
        return redirect()->route('admin.kb.index')->with('status', 'Article deleted successfully.');
    }
}
