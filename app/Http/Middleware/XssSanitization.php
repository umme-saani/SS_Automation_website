<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

class XssSanitization
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $excludeRoutes = ['voyager.settings.store', 'voyager.settings.update', 'voyager.pages.store', 'voyager.pages.update']; // add routes where this middleware needs to be disabled

        if (!in_array(get_current_route_name(), $excludeRoutes)) {
            $input = $request->all();

            array_walk_recursive($input, function(&$input) {
                // Uploaded files must reach the controllers untouched
                // Empty fields stay empty (null) for nullable number columns
                if ($input instanceof UploadedFile || $input === null) {
                    return;
                }

                $input = strip_tags((string) $input, config('ssautomation.allowed_tags_for_sanitization'));
            });

            $request->merge($input);
        }

        return $next($request);
    }
}
