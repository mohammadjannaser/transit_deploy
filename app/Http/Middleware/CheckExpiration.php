<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;

class CheckExpiration
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle($request, Closure $next)
    {
        $settings = Setting::first();
        $expirationDate = $settings->expiration_date ? Carbon::parse($settings->expiration_date) : null;
    
        if ($expirationDate !== null && Carbon::now()->greaterThan($expirationDate)) {
            return redirect()->route('expired');
        }
    
        return $next($request);
    }
    
    
}
