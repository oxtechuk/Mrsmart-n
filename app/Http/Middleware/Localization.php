<?php

namespace App\Http\Middleware;

use App\Models\Language;
use Closure;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class Localization
{
    /**
     * Handle an incoming request.
     * يقرأ اللغة من URL prefix أولاً (ar|en)، ثم من الـ session، ثم اللغة الافتراضية.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        // 1. حاول قراءة اللغة من أول segment في الـ URL (مثال: /ar/ أو /en/)
        $langSegment = $request->segment(1);

        if (in_array($langSegment, ['ar', 'en'])) {
            $language = Language::where('name', $langSegment)->whereType('Website')->first();
            if ($language) {
                Session::put('language', $language->id);
                App::setLocale($language->name);
                \Illuminate\Support\Facades\URL::defaults(['lang' => App::getLocale()]);
                return $next($request);
            }
        }

        // 2. Fallback: الـ session
        if (Session::has('language')) {
            $language = Language::find(Session::get('language'));
        } else {
            $language = Language::whereType('Website')->where('is_default', 1)->first();
        }

        if (!$language) {
            $language = Language::whereType('Website')->where('is_default', 1)->first();
        }

        App::setLocale($language->name);
        \Illuminate\Support\Facades\URL::defaults(['lang' => App::getLocale()]);
        return $next($request);
    }
}
