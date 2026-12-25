<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

/**
 * Picks the page language: ?lang=xx in the URL wins and is remembered in the
 * session; otherwise the remembered choice; otherwise English.
 */
class SetLocale
{
    public const LOCALES = [
        'en' => ['name' => 'English', 'dir' => 'ltr'],
        'ar' => ['name' => 'العربية', 'dir' => 'rtl'],
        'es' => ['name' => 'Español', 'dir' => 'ltr'],
        'it' => ['name' => 'Italiano', 'dir' => 'ltr'],
        'fr' => ['name' => 'Français', 'dir' => 'ltr'],
        'de' => ['name' => 'Deutsch', 'dir' => 'ltr'],
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $lang = $request->query('lang');

        if ($lang && isset(self::LOCALES[$lang])) {
            $request->session()->put('locale', $lang);
        } else {
            $lang = $request->session()->get('locale', 'en');
        }

        App::setLocale(isset(self::LOCALES[$lang]) ? $lang : 'en');

        return $next($request);
    }
}
