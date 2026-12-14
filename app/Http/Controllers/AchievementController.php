<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AchievementController extends Controller
{
    public function index(Request $request): View
    {
        $driver = DB::connection()->getDriverName();
        $query = Achievement::with('members');

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $operator = $driver === 'pgsql' ? 'ilike' : 'like';

            $query->where(function ($q) use ($search, $operator) {
                $q->where('title', $operator, "%{$search}%")
                    ->orWhere('description', $operator, "%{$search}%")
                    ->orWhereHas('members', function ($qMember) use ($search, $operator) {
                        $qMember->where('name', $operator, "%{$search}%");
                    });
            });
        }

        if ($request->filled('level')) {
            $query->where('level', $request->string('level')->toString());
        }

        if ($request->filled('year')) {
            $query->whereYear('date', $request->integer('year'));
        }

        $achievements = $query->orderBy('date', 'desc')->paginate(10)->withQueryString();

        $yearExpression = match ($driver) {
            'sqlite' => "strftime('%Y', date)",
            'mysql', 'mariadb' => 'YEAR(date)',
            default => 'EXTRACT(YEAR FROM date)',
        };

        $availableYears = Achievement::select(DB::raw("{$yearExpression} as year"))
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->map(fn ($year) => (int) $year);

        return view('pages.achievements', compact('achievements', 'availableYears'));
    }
}
