<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStudentLogin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! is_string($request->session()->get('student_name')) || trim($request->session()->get('student_name')) === '' || ! is_string($request->session()->get('student_class')) || trim($request->session()->get('student_class')) === '') {
            return redirect()->route('login');
        }

        return $next($request);
    }
}
