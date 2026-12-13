<?php

namespace App\Http\Controllers;

use App\Services\PythonBackendService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserController extends Controller
{
    protected PythonBackendService $python;

    public function __construct(PythonBackendService $python)
    {
        $this->python = $python;
    }

    public function index(Request $request): View
    {
        $response = $this->python->get(
            '/users/',
            [],
            $request->session()->get('python_access_token')
        );

        abort_unless($response->successful(), $response->status());

        return view('users.index', [
            'users' => $response->json()
        ]);
    }

    
    public function create(Request $request): View
    {
        $response = $this->python->get(
            '/roles/',
            [],
            $request->session()->get('python_access_token')
        );

        abort_unless($response->successful(), $response->status());

        return view('users.create', [
            'roles' => $response->json()
        ]);
    }


    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'max:72'],
            'role_id' => ['required', 'integer', 'min:1'],
        ]);

        $response = $this->python->post(
            '/users/',
            $data,
            $request->session()->get('python_access_token')
        );

        if (!$response->successful()) {
            return back()
                ->withErrors([
                    'email' => $response->json('detail')
                        ?? 'Unable to create user.'
                ])
                ->withInput($request->except('password'));
        }

        return redirect()
            ->route('users.index')
            ->with('success', 'User created successfully.');
    }

    public function edit(Request $request, int $user): View
    {
        $response = $this->python->get(
            '/users/',
            [],
            $request->session()->get('python_access_token')
        );

        abort_unless($response->successful(), $response->status());

        $selectedUser = collect($response->json())
            ->firstWhere('id', $user);

        abort_if(!$selectedUser, 404);

        return view('users.edit', [
            'user' => $selectedUser
        ]);
    }

    public function update(Request $request, int $user): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'email' => ['required', 'email'],
        ]);

        $response = $this->python->put(
            "/users/{$user}",
            $data,
            $request->session()->get('python_access_token')
        );

        if (!$response->successful()) {
            return back()
                ->withErrors([
                    'email' => $response->json('detail')
                        ?? 'Unable to update user.'
                ])
                ->withInput();
        }

        return redirect()
            ->route('users.index')
            ->with('success', 'User updated successfully.');
    }

    public function destroy(Request $request, int $user): RedirectResponse
    {
        $response = $this->python->delete(
            "/users/{$user}",
            $request->session()->get('python_access_token')
        );

        if (!$response->successful()) {
            return back()->withErrors([
                'delete' => $response->json('detail')
                    ?? 'Unable to delete user.'
            ]);
        }

        return redirect()
            ->route('users.index')
            ->with('success', 'User deleted successfully.');
    }
}
