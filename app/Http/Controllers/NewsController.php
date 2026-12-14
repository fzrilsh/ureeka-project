<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\NewsCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $query = News::with(['category', 'authors'])->published();

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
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
            $category = $request->string('category')->toString();
            $query->whereHas('category', function ($q) use ($category) {
                $q->where('slug', $category);
            });
        }

        $news = $query->latest('created_at')->paginate(12)->withQueryString();
        $categories = NewsCategory::orderBy('title')->get();

        return view('pages.news', compact('news', 'categories'));
    }

    public function show(string $slug): View
    {
        $article = News::with(['category', 'authors.division'])
            ->where('slug', $slug)
            ->published()
            ->firstOrFail();

        $relatedNews = News::where('category_id', $article->category_id)
            ->where('id', '!=', $article->id)
            ->published()
            ->latest()
            ->take(3)
            ->get();

        return view('pages.news-detail', compact('article', 'relatedNews'));
    }
}
