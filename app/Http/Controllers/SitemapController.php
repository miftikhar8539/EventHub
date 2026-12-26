<?php

namespace App\Http\Controllers;

use App\Models\Event;

class SitemapController extends Controller
{
    public function __invoke()
    {
        $events = Event::confirmed()->upcoming()->orderBy('start_date')->take(1000)->get(['id', 'updated_at']);

        return response()->view('pages.sitemap', compact('events'))->header('Content-Type', 'application/xml');
    }
}
