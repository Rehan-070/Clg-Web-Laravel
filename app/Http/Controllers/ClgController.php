<?php

namespace App\Http\Controllers;

use App\Models\Clg;
use Illuminate\Http\Request;
use App\Models\DashboardContent;

class ClgController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function event()
    {
        $sections = DashboardContent::all()
            ->groupBy('section')
            ->map(function ($items) {
                return $items->pluck('value', 'field')->toArray();
            });

        return view('event', compact('sections'));
    }
    public function about(){
        return view('about');
    }
    public function contact(){
        return view('contact');
    }
    
    

    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Clg $clg)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Clg $clg)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Clg $clg)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Clg $clg)
    {
        //
    }
}
