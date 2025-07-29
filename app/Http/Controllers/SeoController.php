<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\URL;
use App\Models\Models\News;
use App\Models\Models\Event;
use App\Models\Models\Gallery;
use App\Models\Models\Official;
use App\Models\Models\Department;
use App\Models\Models\Download;
use App\Models\Models\Bid;
use App\Models\Models\TransparencyDoc;
use App\Models\Models\Page;

class SeoController extends Controller
{
    public function sitemap()
    {
        $urls = [
            url('/'),
            url('/about'),
            url('/officials'),
            url('/departments'),
            url('/news'),
            url('/events'),
            url('/gallery'),
            url('/downloads'),
            url('/bids'),
            url('/transparency-seal'),
            url('/contact'),
            url('/feedback'),
        ];
        // Add dynamic URLs for news, events, etc.
        foreach (News::all() as $item) {
            $urls[] = url('/news/' . $item->slug);
        }
        foreach (Event::all() as $item) {
            $urls[] = url('/events/' . $item->slug);
        }
        foreach (Gallery::all() as $item) {
            $urls[] = url('/gallery/' . $item->slug);
        }
        foreach (Download::all() as $item) {
            $urls[] = url('/downloads/' . $item->slug);
        }
        foreach (Bid::all() as $item) {
            $urls[] = url('/bids/' . $item->slug);
        }
        foreach (TransparencyDoc::all() as $item) {
            $urls[] = url('/transparency-seal/' . $item->slug);
        }
        foreach (Page::all() as $item) {
            $urls[] = url('/' . $item->slug);
        }
        $xml = view('seo.sitemap', ['urls' => $urls])->render();
        return response($xml, 200)->header('Content-Type', 'application/xml');
    }

    public function robots()
    {
        $content = "User-agent: *\nAllow: /\nSitemap: " . url('/sitemap.xml') . "\n";
        return response($content, 200)->header('Content-Type', 'text/plain');
    }
}
