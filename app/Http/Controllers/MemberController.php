<?php

namespace App\Http\Controllers;

use App\Models\Division;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(Request $request): View
    {
        $driver = DB::connection()->getDriverName();
        $operator = $driver === 'pgsql' ? 'ilike' : 'like';
        $search = $request->filled('search') ? $request->string('search')->toString() : null;
        $divisionId = $request->filled('division') ? $request->string('division')->toString() : null;

        $memberFilter = function ($query) use ($search, $operator): void {
            $query->active();

            if ($search !== null) {
                $query->where(function ($q) use ($search, $operator) {
                    $q->where('name', $operator, "%{$search}%")
                        ->orWhere('role', $operator, "%{$search}%");
                });
            }
        };

        $divisionsQuery = Division::with(['members' => function ($query) use ($memberFilter) {
            $memberFilter($query);
            $query->orderBy('is_leader', 'desc')->orderBy('name', 'asc');
        }])
            ->whereHas('members', $memberFilter)
            ->orderBy('level', 'asc')
            ->orderBy('created_at', 'asc');

        if ($divisionId !== null) {
            $divisionsQuery->where('id', $divisionId);
        }

        $divisions = $divisionsQuery->get();
        $allDivisions = Division::orderBy('level')->orderBy('name')->get();

        return view('pages.members', compact('divisions', 'allDivisions'));
    }
}
