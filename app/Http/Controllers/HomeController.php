<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\Division;
use App\Models\News;
use App\Models\Partner;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $partners = Partner::where('is_active', true)->get();

        $divisions = Division::with(['members' => function ($query) {
            $query->where('is_active', true)
                ->orderBy('is_leader', 'desc')
                ->orderBy('name', 'asc');
        }])
            ->whereHas('members', function ($query) {
                $query->where('is_active', true);
            })
            ->orderBy('level', 'asc')
            ->orderBy('created_at', 'asc')
            ->get();

        $achievements = Achievement::with('members')
            ->orderBy('date', 'desc')
            ->take(3)
            ->get();

        $latestNews = News::with(['category', 'authors'])
            ->where('status', 'published')
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        $popularNews = News::with(['category', 'authors'])
            ->where('status', 'published')
            ->inRandomOrder()
            ->take(2)
            ->get();

        return view('pages.home', compact('partners', 'divisions', 'achievements', 'latestNews', 'popularNews'));
    }
}
