<?php

namespace App\Http\Controllers;

use App\Models\Internship;
use Illuminate\Http\Request;


class InternshipController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $internships = Internship::latest()->paginate(10);
        return view('internships.index', compact('internships'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (auth()->user()->role !== 'company') {
            abort(403, 'Only company accounts can post internships.');
        }

        return view('internships.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (auth()->user()->role !== 'company') {
            abort(403, 'Only company accounts can post internships.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'description' => 'required',
            'salary' => 'nullable|integer',
        ]);

        $validated['user_id'] = auth()->id();

        Internship::create($validated);

        return redirect('/dashboard')->with('success', 'Internship posted successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Internship $internship)
    {
        $existingApplication = null;
        if (auth()->check() && auth()->user()->role === 'student') {
            $existingApplication = \App\Models\Application::where('user_id', auth()->id())
                ->where('internship_id', $internship->id)
                ->first();
        }

        return view('internships.show', compact('internship', 'existingApplication'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Internship $internship)
    {
        if ($internship->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        return view('internships.edit', compact('internship'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Internship $internship)
    {
        if ($internship->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'description' => 'required',
            'salary' => 'nullable|integer',
        ]);

        $internship->update($validated);

        return redirect()->route('internships.show', $internship)->with('success', 'Internship updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Internship $internship)
    {
        if ($internship->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $internship->delete();

        return redirect('/dashboard')->with('success', 'Internship deleted successfully.');
    }
}
