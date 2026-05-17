<?php

namespace App\Http\Controllers;

use App\Models\Blood;
use Illuminate\Http\Request;

class BloodController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bloods = Blood::orderBy('donation_date', 'desc')->get();

        return view('bloods.index', compact('bloods'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('bloods.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'donor_name' => 'required|string|max:255',
            'blood_type' => 'required|string|max:5',
            'quantity' => 'required|integer|min:1',
            'status' => 'required|in:available,used,expired',
            'donation_date' => 'required|date',
        ]);

        Blood::create($validated);

        return redirect()->route('bloods.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Blood $blood)
    {
        return view('bloods.edit', compact('blood'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Blood $blood)
    {
        $validated = $request->validate([
            'donor_name' => 'required|string|max:255',
            'blood_type' => 'required|string|max:5',
            'quantity' => 'required|integer|min:1',
            'status' => 'required|in:available,used,expired',
            'donation_date' => 'required|date',
        ]);

        $blood->update($validated);

        return redirect()->route('bloods.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Blood $blood)
    {
        $blood->delete();

        return redirect()->route('bloods.index');
    }
}
