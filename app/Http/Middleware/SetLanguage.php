<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SetLanguage
{
    public function handle(Request $request, Closure $next)
    {
        $locale = 'en';

        if (auth()->check()) {
            $locale = auth()->user()->language ?? 'en';
        } elseif ($request->session()->has('locale')) {
            $locale = $request->session()->get('locale');
        }

        App::setLocale(in_array($locale, ['en', 'th']) ? $locale : 'en');

        return $next($request);
    }
}
