<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CanonicalPublicUrl
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! app()->environment('production') || ! in_array($request->method(), ['GET', 'HEAD'], true)) {
            return $next($request);
        }

        $canonicalBase = rtrim((string) config('app.url'), '/');
        $canonicalHost = parse_url($canonicalBase, PHP_URL_HOST);
        $canonicalScheme = parse_url($canonicalBase, PHP_URL_SCHEME);
        $path = '/'.trim($request->getPathInfo(), '/');
        $path = $path === '/' ? '/' : $path;

        if (
            strcasecmp((string) $request->getHost(), (string) $canonicalHost) === 0
            && $request->getScheme() === $canonicalScheme
            && $request->getPathInfo() === $path
        ) {
            return $next($request);
        }

        $canonicalUrl = $canonicalBase.$path;
        if ($request->getQueryString()) {
            $canonicalUrl .= '?'.$request->getQueryString();
        }

        return redirect()->to($canonicalUrl, 301);
    }
}
