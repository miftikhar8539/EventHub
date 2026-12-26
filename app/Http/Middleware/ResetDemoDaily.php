<?php

namespace App\Http\Middleware;

use App\Support\DemoData;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

/** Demo site only: the first visit of the day puts the sample data back. */
class ResetDemoDaily
{
    public function handle(Request $request, Closure $next): Response
    {
        if (config('eventhub.demo') && config('eventhub.demo_password')
            && Cache::add('demo-reset-'.now()->toDateString(), true, now()->addDays(2))) {
            DemoData::reset(config('eventhub.demo_password'));
        }

        return $next($request);
    }
}
