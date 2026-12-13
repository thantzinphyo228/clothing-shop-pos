<?php

namespace App\Http\Controllers;

use App\Services\PythonBackendService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Http\Client\ConnectionException;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(
        Request $request,
        PythonBackendService $python
    ): RedirectResponse {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        try {
            $response = $python->post('/auth/login', $credentials);

            if (!$response->successful()) {
                return back()
                    ->withErrors([
                        'email' => 'Invalid email or password.',
                    ])
                    ->onlyInput('email');
            }

            $token = $response->json('access_token');

            if (!$token) {
                return back()->withErrors([
                    'email' => 'Invalid response from authentication server.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();

            $request->session()->put(
                'python_access_token',
                $token
            );

            return redirect()->route('dashboard');

        } catch (ConnectionException $exception) {
            return back()
                ->withErrors([
                    'email' => 'Python authentication server is unavailable.',
                ])
                ->onlyInput('email');
        }
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('python_access_token');

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('welcome.preview');
    }
}
