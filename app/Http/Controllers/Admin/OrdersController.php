<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class OrdersController extends Controller
{
    public function index()
    {
        $orders = Order::orderByDesc('published_at')->paginate(20);
        return Inertia::render('Admin/Orders/Index', [
            'orders' => $orders,
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Orders/Create');
    }

    public function store()
    {
        //
    }

    public function show(Order $order)
    {
        return Inertia::render('Admin/Orders/Show');
    }

    public function edit(Order $order)
    {
        return Inertia::render('Admin/Orders/Edit');
    }

    public function update()
    {
        //
    }

    public function destroy(Order $order): RedirectResponse
    {
        $order->delete();
        return redirect()->route('admin.orders.index')->with('success', 'Order deleted successfully.');
    }
}
