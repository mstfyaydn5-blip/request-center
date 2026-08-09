<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        // A user's own choice (via the language switcher) always wins.
        // Otherwise fall back to the system-wide default language set
        // by the admin in Settings > System.
        $locale = session('locale', Setting::get('language', config('app.locale')));

        app()->setLocale($locale);

        return $next($request);
    }
}