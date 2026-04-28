<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AchievementController extends Controller
{
    public function index(Request $request)
    {
        $query = Achievement::with('members');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'ilike', "%{$search}%")
                    ->orWhere('description', 'ilike', "%{$search}%")
                    ->orWhereHas('members', function ($qMember) use ($search) {
                        $qMember->where('name', 'ilike', "%{$search}%");
                    });
            });
        }

        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }

        if ($request->filled('year')) {
            $query->whereYear('date', $request->year);
        }

        $achievements = $query->orderBy('date', 'desc')->paginate(10);

        $availableYears = Achievement::select(DB::raw('EXTRACT(YEAR FROM date) as year'))
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');

        return view('pages.achievements', compact('achievements', 'availableYears'));
    }
}
