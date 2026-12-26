<?php

namespace App\Http\Controllers;

use App\Models\Event;

class SitemapController extends Controller
{
    public function __invoke()
    {
        $events = Event::confirmed()->upcoming()->orderBy('start_date')->take(1000)->get(['id', 'title', 'updated_at']);

        // The first line stays out of the view: hosts with short tags on read "<?xml" as PHP code.
        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n".view('pages.sitemap', compact('events'))->render();

        return response($xml)->header('Content-Type', 'application/xml');
    }
}
