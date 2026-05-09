<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\NewsCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $query = News::with(['category', 'authors'])->where('status', 'published');

        if ($request->filled('search')) {
            $search = $request->search;
            $operator = DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';

            $query->where(function ($q) use ($search, $operator) {
                $q->where('title', $operator, "%{$search}%")
                    ->orWhere('content', $operator, "%{$search}%")
                    ->orWhereHas('authors', function ($qAuthor) use ($search, $operator) {
                        $qAuthor->where('name', $operator, "%{$search}%");
                    });
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        $news = $query->latest('created_at')->paginate(12);
        $categories = NewsCategory::orderBy('title')->get();

        return view('pages.news', compact('news', 'categories'));
    }

    public function show(string $slug)
    {
        $article = News::with(['category', 'authors.division'])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $relatedNews = News::where('category_id', $article->category_id)
            ->where('id', '!=', $article->id)
            ->where('status', 'published')
            ->latest()
            ->take(3)
            ->get();

        return view('pages.news-detail', compact('article', 'relatedNews'));
    }
}
