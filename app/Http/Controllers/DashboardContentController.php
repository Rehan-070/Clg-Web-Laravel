<?php

namespace App\Http\Controllers;

use App\Models\DashboardContent;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;   // 👈 add this

class DashboardContentController extends Controller
{
    /**
     * Show all content sections for editing.
     */
    public function index()
    {
        // total teams count
        $totalTeams = Team::count();

        // event-wise stats
        $eventStats = Team::select('selected_event', DB::raw('COUNT(*) as count'))
            ->groupBy('selected_event')
            ->get();

        // fetch all teams with members
        $teams = Team::with('members')->get();

        return view('admin_dashboard', compact('totalTeams', 'eventStats', 'teams'));
    }

    public function editAll()
    {
        $sections = DashboardContent::all()
            ->groupBy('section')
            ->map(function ($items) {
                return $items->pluck('value', 'field')->toArray();
            });

        return view('dashboard', compact('sections'));
    }

    /**
     * Update all section content in storage.
     */
    public function updateAll(Request $request)
    {
        $input = $request->input('contents', []);

        foreach ($input as $section => $fields) {
            foreach ($fields as $field => $value) {
                DashboardContent::updateOrCreate(
                    ['section' => $section, 'field' => $field],
                    ['value' => $value]
                );
            }
        }

        return redirect()->back()->with('success', 'Content updated successfully!');
    }
}
