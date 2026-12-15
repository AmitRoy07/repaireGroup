<?php

namespace App\Http\Middleware;

use App\Models\RedirectRule;
use App\Services\SearchTools;
use Closure;
use Illuminate\Http\Request;

class ApplyRedirectRules
{
    public function handle(Request $request, Closure $next)
    {
        $path = '/'.ltrim($request->path(), '/');
        if (in_array($request->method(), ['GET', 'HEAD'], true) && $path !== '/' && SearchTools::publicPath($path)) {
            $rule = RedirectRule::where('source', $path)->where('active', true)->first();
            if ($rule && in_array($rule->status, [301, 302], true)
                && ! SearchTools::redirectError($rule->source, $rule->destination, $rule->id)) {
                return redirect($rule->destination, $rule->status);
            }
        }

        return $next($request);
    }
}
