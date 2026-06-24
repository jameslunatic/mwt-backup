<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Models\Bid;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;

class BidController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $user = $request->user();
            if (!($user && $user->isAdmin())) {
                abort(403, 'Unauthorized action.');
            }
            return $next($request);
        });
    }
    public function index()
    {
        $bids = Bid::orderByDesc('published_at')->paginate(20);
        return Inertia::render('Admin/Bids/Index', [
            'bids' => $bids,
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Bids/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        // Authorization
        if (!($request->user() && $request->user()->isAdmin())) {
            abort(403);
        }

        // Validation (from StoreBidRequest)
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:bids,slug'],
            'description' => ['nullable', 'string'],
            'file' => ['required', 'string', 'max:255'],
            'status' => ['required', 'in:open,closed,awarded,cancelled'],
            'published_at' => ['nullable', 'date'],
        ]);

        Bid::create($data);

        return redirect()->route('admin.bids.index')->with('success', 'Bid created successfully.');
    }

    public function show(Bid $bid)
    {
        return Inertia::render('Admin/Bids/Show', [
            'bid' => $bid,
            'metaTitle' => $bid->title,
            'metaDescription' => str()->limit(strip_tags($bid->description), 150),
            'metaImage' => null,
        ]);
    }

    public function edit(Bid $bid)
    {
        return Inertia::render('Admin/Bids/Edit', [
            'bid' => $bid,
        ]);
    }

    public function update(Request $request, Bid $bid): RedirectResponse
    {
        // Authorization (from UpdateBidRequest)
        if (!($request->user() && $request->user()->isAdmin())) {
            abort(403);
        }

        // Validation (from UpdateBidRequest)
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('bids', 'slug')->ignore($bid->id),
            ],
            'description' => ['nullable', 'string'],
            'file' => ['required', 'string', 'max:255'],
            'status' => ['required', 'in:open,closed,awarded,cancelled'],
            'published_at' => ['nullable', 'date'],
        ]);

        $bid->update($data);

        return redirect()->route('admin.bids.index')->with('success', 'Bid updated successfully.');
    }

    public function destroy(Bid $bid): RedirectResponse
    {
        $bid->delete();
        return redirect()->route('admin.bids.index')->with('success', 'Bid deleted successfully.');
    }
}
