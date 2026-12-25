<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

/**
 * Translates finished HTML pages into the active language.
 *
 * Pages are written in English. For Arabic, Spanish and Italian this swaps each
 * text node and user-facing attribute for its translation in lang/{locale}.json
 * (English text => translation), plus the number/date phrases in
 * lang/patterns.php. Text with no translation stays in English.
 */
class TranslateHtml
{
    private array $dict = [];
    private array $patterns = [];
    private string $locale = 'en';

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $this->locale = App::getLocale();

        $type = (string) $response->headers->get('Content-Type');
        if ($this->locale === 'en' || ! str_contains($type, 'text/html') || ! method_exists($response, 'getContent')) {
            return $response;
        }

        $file = lang_path($this->locale.'.json');
        if (! is_file($file)) {
            return $response;
        }
        $this->dict = json_decode(file_get_contents($file), true) ?: [];
        $this->patterns = is_file(lang_path('patterns.php')) ? require lang_path('patterns.php') : [];

        $response->setContent($this->translate((string) $response->getContent()));

        return $response;
    }

    private function translate(string $html): string
    {
        // Leave scripts and styles untouched.
        $parts = preg_split('#(<(script|style)\b.*?</\2>)#is', $html, -1, PREG_SPLIT_DELIM_CAPTURE);
        $out = '';
        for ($i = 0; $i < count($parts); $i++) {
            $chunk = $parts[$i];
            if (preg_match('#^<(script|style)\b#i', $chunk)) {
                $out .= $chunk;
                $i++; // skip the captured tag name
                continue;
            }
            $chunk = preg_replace_callback('/>([^<>]+)</u', fn ($m) => '>'.$this->text($m[1]).'<', $chunk);
            $chunk = preg_replace_callback(
                '/\b(placeholder|alt|aria-label|title|content|data-i18n)="([^"]*)"/u',
                fn ($m) => $m[1].'="'.$this->attr($m[2]).'"',
                $chunk
            );
            $out .= $chunk;
        }

        return $out;
    }

    private function text(string $raw): string
    {
        $t = $this->lookup($raw);

        return $t === null ? $raw : $this->keepSpace($raw, htmlspecialchars($t, ENT_NOQUOTES | ENT_HTML5, 'UTF-8', false));
    }

    private function attr(string $raw): string
    {
        $t = $this->lookup($raw);

        return $t === null ? $raw : htmlspecialchars($t, ENT_QUOTES | ENT_HTML5, 'UTF-8', false);
    }

    private function lookup(string $raw): ?string
    {
        $plain = trim(preg_replace('/\s+/u', ' ', html_entity_decode($raw, ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        if ($plain === '' || ! preg_match('/\p{L}{2,}/u', $plain)) {
            return null;
        }
        if (array_key_exists($plain, $this->dict)) {
            return $this->dict[$plain];
        }
        foreach ($this->patterns as $regex => $langs) {
            if (isset($langs[$this->locale]) && preg_match($regex, $plain, $m)) {
                return preg_replace_callback('/\{(t?)(\d)\}/', function ($p) use ($m) {
                    $v = $m[(int) $p[2]] ?? '';

                    return $p[1] === 't' ? ($this->dict[$v] ?? $v) : $v;
                }, $langs[$this->locale]);
            }
        }

        return null;
    }

    private function keepSpace(string $raw, string $t): string
    {
        preg_match('/^\s*/u', $raw, $a);
        preg_match('/\s*$/u', $raw, $b);

        return $a[0].$t.$b[0];
    }
}
