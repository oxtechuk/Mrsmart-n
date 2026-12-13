<?php

namespace App\Http\Middleware;

use App\Models\Language;
use Closure;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\App;

class AdminLocalization
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $language = Language::whereType('Dashboard')->where('is_default', 1)->first();
        if (!$language) {
            $language = Language::where('is_default', 1)->first() ?? Language::first();
        }

        if ($language) {
            App::setlocale($language->name);
        }
        
        \Illuminate\Support\Facades\URL::defaults(['lang' => App::getLocale()]);

        return $next($request);
    }
}
