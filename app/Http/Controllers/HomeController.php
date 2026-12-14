<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\Division;
use App\Models\News;
use App\Models\Partner;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $partners = Partner::active()->get();

        $divisions = Division::with(['members' => function ($query) {
            $query->active()
                ->orderBy('is_leader', 'desc')
                ->orderBy('name', 'asc');
        }])
            ->whereHas('members', function ($query) {
                $query->active();
            })
            ->orderBy('level', 'asc')
            ->orderBy('created_at', 'asc')
            ->get();

        $achievements = Achievement::with('members')
            ->orderBy('date', 'desc')
            ->take(3)
            ->get();

        $latestNews = News::with(['category', 'authors'])
            ->published()
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        $popularNews = News::with(['category', 'authors'])
            ->published()
            ->inRandomOrder()
            ->take(2)
            ->get();

        return view('pages.home', compact('partners', 'divisions', 'achievements', 'latestNews', 'popularNews'));
    }
}
