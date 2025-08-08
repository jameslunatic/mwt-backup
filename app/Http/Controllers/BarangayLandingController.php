<?php

namespace App\Http\Controllers;

use App\Models\Barangay;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BarangayLandingController extends Controller
{
    /**
     * Display a listing of barangays for the public landing page.
     */
    public function index()
    {
        $barangays = Barangay::select('id', 'name', 'description', 'captain', 'contact_number', 'email', 'address', 'population', 'land_area', 'coordinates')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return Inertia::render('BarangayLanding/Index', [
            'barangays' => $barangays
        ]);
    }

    /**
     * Display the specified barangay.
     */
    public function show($id)
    {
        $barangay = Barangay::where('id', $id)
            ->where('is_active', true)
            ->firstOrFail();

        return Inertia::render('BarangayLanding/Show', [
            'barangay' => $barangay
        ]);
    }
}
