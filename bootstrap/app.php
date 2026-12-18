<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Foundation\Configuration\Exceptions;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__.'/../routes/web.php', commands: __DIR__.'/../routes/console.php', health: '/up')
    ->withMiddleware(function (Middleware $middleware): void {})
    ->withExceptions(function (Exceptions $exceptions): void {
        // Stale form (expired/regenerated session token): send the user back instead of a bare 419 page.
        $exceptions->render(function (\Illuminate\Session\TokenMismatchException $e, \Illuminate\Http\Request $request) {
            if ($request->session()->has('student_name') && $request->session()->has('student_class')) {
                return redirect()->route('home');
            }
            return redirect()->route('login')->withInput($request->except('_token'))
                ->withErrors(['nama' => 'Sesi habis, silakan klik Masuk lagi.']);
        });
    })
    ->create();
