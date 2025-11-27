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
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class OrdersController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only(['search', 'status', 'category', 'year']);

        $ordersQuery = Order::query()
            // Search filter: targets order number or description
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('order_number', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            // Status filter
            ->when($filters['status'] ?? null, function ($query, $status) {
                if ($status !== 'all') {
                    $query->where('status', $status);
                }
            })
            // Category filter
            ->when($filters['category'] ?? null, function ($query, $category) {
                if ($category !== 'all') {
                    $query->where('category', $category);
                }
            })
            // Year filter (uses WHERE YEAR(published_at) = ?)
            ->when($filters['year'] ?? null, function ($query, $year) {
                if ($year !== 'all') {
                    $query->whereYear('published_at', $year);
                }
            })
            ->orderByDesc('published_at');

        $orders = $ordersQuery->paginate(20)->withQueryString();

        // Get all unique published years for the filter dropdown
        $publishedYears = Order::select(DB::raw('YEAR(published_at) as year'))
            ->whereNotNull('published_at') // Ensure we only count orders with a published_at date
            ->distinct()
            ->pluck('year')
            ->sortDesc()
            ->values()
            ->toArray();

        return Inertia::render('Admin/Orders/Index', [
            'orders' => $orders,
            'publishedYears' => $publishedYears,
            'filters' => $filters, // Pass current filters back to Vue
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Orders/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'category' => ['required', 'string', Rule::in(['administrative', 'executive'])],
            'order_number' => ['required', 'integer', 'min:1', 'unique:orders,order_number'],
            'description' => ['nullable', 'string'], // No separate 'excerpt' validation
            'status' => ['required', 'string', Rule::in(['draft', 'published', 'archived'])],
            'published_at' => ['required', 'date'],
            'attached_file' => ['required', 'file', 'max:102400'], // Max 100MB
        ]);

        $data = $validatedData;
        $attachedFile = $request->file('attached_file');

        unset($data['attached_file']);

        // Slug generation (example: ao-001-2025)
        $categoryPrefix = strtolower(substr($data['category'], 0, 1) . 'o');
        $orderNumberPadded = str_pad($data['order_number'], 3, '0', STR_PAD_LEFT);
        $year = Carbon::parse($data['published_at'])->format('Y');

        $slug = "{$categoryPrefix}-{$orderNumberPadded}-{$year}";

        // Ensure slug is unique
        $originalSlug = $slug;
        $count = 1;
        while (Order::where('slug', $slug)->exists()) {
             $slug = $originalSlug . '-' . $count++;
        }
        $data['slug'] = $slug;

        // Single File Upload
        try {
            $filename = time() . '_' . uniqid() . '_' . $attachedFile->getClientOriginalName();
            $path = $attachedFile->storeAs('orders', $filename, 'public'); // Store in 'orders' directory

            if ($path) {
                $fileMetadata = [
                    'original_name' => $attachedFile->getClientOriginalName(),
                    'filename' => $filename,
                    'path' => $path,
                    'size' => $attachedFile->getSize(),
                    'mime_type' => $attachedFile->getMimeType(),
                    'uploaded_at' => now()->toISOString(),
                ];

                // Store file metadata as a JSON string in the string column
                $data['file'] = json_encode($fileMetadata);
            } else {
                return redirect()->back()->withErrors(['attached_file' => 'Failed to store the uploaded file.']);
            }
        } catch (\Exception $e) {
            Log::error('OrdersController@store: File upload error: ' . $e->getMessage());
            return redirect()->back()->withErrors(['attached_file' => 'An error occurred during file upload.']);
        }

        Order::create($data);

        return redirect()->route('admin.orders.index')->with('success', 'Order created successfully.');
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
        if ($order->file) {
            $fileData = json_decode($order->file, true);
            if (isset($fileData['path'])) {
                Storage::disk('public')->delete($fileData['path']);
            }
        }

        $order->delete();
        return redirect()->route('admin.orders.index')->with('success', 'Order deleted successfully.');
    }
}
