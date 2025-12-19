<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HelpCenterController extends Controller
{
    public function index(Request $request)
    {
        $query = \App\Models\KnowledgeBaseArticle::where('is_published', true);

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        if ($request->has('category')) {
            $query->where('category', $request->get('category'));
        }

        $articles = $query->latest()->paginate(12);
        
        return view('help-center.index', compact('articles'));
    }

    public function show($slug)
    {
        $article = \App\Models\KnowledgeBaseArticle::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();
            
        return view('help-center.show', compact('article'));
    }
}
