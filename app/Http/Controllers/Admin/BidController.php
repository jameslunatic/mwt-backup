<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Models\Bid;
use App\Http\Requests\Admin\StoreBidRequest;
use App\Http\Requests\Admin\UpdateBidRequest;
use Inertia\Inertia;
use Illuminate\Http\RedirectResponse;

class BidController extends Controller
{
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

    public function store(StoreBidRequest $request): RedirectResponse
    {
        $data = $request->validated();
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

    public function update(UpdateBidRequest $request, Bid $bid): RedirectResponse
    {
        $data = $request->validated();
        $bid->update($data);
        return redirect()->route('admin.bids.index')->with('success', 'Bid updated successfully.');
    }

    public function destroy(Bid $bid): RedirectResponse
    {
        $bid->delete();
        return redirect()->route('admin.bids.index')->with('success', 'Bid deleted successfully.');
    }
}
