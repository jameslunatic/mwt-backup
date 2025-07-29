<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class PublicController extends Controller
{
    public function show(Request $request, $any = null)
    {
        // Map $any to a Vue page, e.g. /about -> Public/About.vue
        $page = $any ? 'Public/' . collect(explode('/', $any))->map(fn($part) => ucfirst($part))->implode('/') : 'Public/Home';
        if (!view()->exists("js/pages/{$page}.vue")) {
            abort(404);
        }
        return Inertia::render($page);
    }
}
