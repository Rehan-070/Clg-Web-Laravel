<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Team;
use App\Models\Member;
use App\Models\Student;

class EventController extends Controller
{
    // Show the form
    public function create()
    {
        return view('event_register');
    }

    // Store form data
    public function store(Request $request)
    {
        $request->validate([
            'team_name' => 'required|string|max:255',
            'selected_event' => 'required|string',
            'members.*.prn' => 'required',
            'members.*.roll' => 'required',
            'members.*.branch' => 'required',
            'members.*.year' => 'required',
            'members.*.mobile' => 'required|digits:10',
            'members.*.email' => 'required|email',
        ]);

        // Save Team
        $team = Team::create([
            'team_name' => $request->team_name,
            'selected_event' => $request->selected_event,
        ]);

        $student = Student::find(session('student_id'));

        // ✅ Loop through all submitted members
        foreach ($request->members as $index => $member) {
            Member::create([
                'team_id' => $team->id,
                'prn' => $member['prn'],
                'roll' => $member['roll'],
                'branch' => $member['branch'],
                'year' => $member['year'],
                'mobile' => $member['mobile'],
                // First member → force logged-in student's email
                'email' => $index == 0 ? strtolower($student->email) : strtolower($member['email']),
                // First member = leader
                'is_leader' => $index == 0,
            ]);
        }

        return redirect()->back()->with('success', 'Team Registered Successfully!');
    }
}
