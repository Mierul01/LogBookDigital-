<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BlockInDemo
{
    /**
     * In the public demo, stop changes that would spoil the demo for the next visitor
     * (accounts, semesters, passwords) or let strangers store files on the server.
     * "demo" blocks the request, "demo:files" only blocks requests that carry files.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, ?string $only = null): Response
    {
        if (! config('logbook.demo') || $request->isMethodSafe()) {
            return $next($request);
        }

        if ($only === 'files' && $request->allFiles() === []) {
            return $next($request);
        }

        $message = $only === 'files'
            ? 'File uploads are turned off in the live demo. Save the entry without files.'
            : 'This is turned off in the live demo, so the sample data stays the same for everyone.';

        return back()->withInput($request->except(['password', 'password_confirmation', 'current_password']))
            ->withErrors(['demo' => $message]);
    }
}
