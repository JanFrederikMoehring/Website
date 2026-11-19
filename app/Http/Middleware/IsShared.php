<?php

namespace App\Http\Middleware;

use App\Models\ShareLink;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class IsShared
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        $requestShareLink = $request->route('shareLink');

        $shareLink =
        DB::table('share_links')
            ->where('share_link_uuid', $requestShareLink)
            ->value('id');




        if ($shareLink === null) {
            abort(500);
        }





        return $next($request);
    }
}
