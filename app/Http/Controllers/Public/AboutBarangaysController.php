<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Barangay;
use Inertia\Inertia;

class AboutBarangaysController extends Controller
{
    /**
     * Display a listing of barangays for the about us page.
     */
    public function index()
    {
        $barangays = Barangay::where('is_active', true)
            ->orderBy('name')
            ->get();

        return Inertia::render('Public/About/Barangays', [
            'barangays' => $barangays
        ]);
    }
}
