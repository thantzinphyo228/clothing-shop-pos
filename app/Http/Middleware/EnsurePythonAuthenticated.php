<?php

namespace App\Http\Middleware;

use App\Services\PythonBackendService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\Client\ConnectionException;

class EnsurePythonAuthenticated
{
    protected PythonBackendService $python;

    public function __construct(PythonBackendService $python)
    {
        $this->python = $python;
    }

    public function handle(
        Request $request,
        Closure $next
    ): Response {
        $token = $request->session()->get('python_access_token');

        if (!$token) {
            return redirect()->route('welcome.preview');
        }

        try {
            $response = $this->python->get('/auth/me', [], $token);

            if (!$response->successful()) {
                $request->session()->forget([
                    'python_access_token',
                    'python_user',
                ]);

                return redirect()
                    ->route('welcome.preview')
                    ->with('session_expired', 'Your session has expired. Please sign in again.');
            }

            $request->session()->put(
                'python_user',
                $response->json()
            );

        } catch (ConnectionException $exception) {
            abort(503, 'Authentication server is unavailable. Please try again later.');
        }

        return $next($request);
    }
}
