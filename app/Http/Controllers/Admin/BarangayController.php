<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Models\Barangay;

class BarangayController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barangays = Barangay::latest()->paginate(10);
        
        return Inertia::render('Admin/Barangays/Index', [
            'barangays' => $barangays
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Admin/Barangays/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'captain' => 'required|string|max:255',
            'contact_number' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'address' => 'required|string',
            'population' => 'required|integer|min:0',
        ]);

        Barangay::create($validated);

        return redirect()->route('admin.barangays.index')
            ->with('flash.success', 'Barangay created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Barangay $barangay)
    {
        return Inertia::render('Admin/Barangays/Show', [
            'barangay' => $barangay
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Barangay $barangay)
    {
        return Inertia::render('Admin/Barangays/Edit', [
            'barangay' => $barangay
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Barangay $barangay)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'captain' => 'required|string|max:255',
            'contact_number' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'address' => 'required|string',
            'population' => 'required|integer|min:0',
        ]);

        $barangay->update($validated);

        return redirect()->route('admin.barangays.index')
            ->with('flash.success', 'Barangay updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Barangay $barangay)
    {
        $barangay->delete();

        return redirect()->route('admin.barangays.index')
            ->with('flash.success', 'Barangay deleted successfully.');
    }
}
