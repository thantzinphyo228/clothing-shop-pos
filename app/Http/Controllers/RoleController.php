<?php

namespace App\Http\Controllers;

use App\Services\PythonBackendService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RoleController extends Controller
{
    protected PythonBackendService $python;

    public function __construct(PythonBackendService $python)
    {
        $this->python = $python;
    }

    public function index(Request $request): View
    {
        $response = $this->python->get(
            '/roles/',
            [],
            $request->session()->get('python_access_token')
        );

        abort_unless($response->successful(), $response->status());

        return view('roles.index', [
            'roles' => $response->json()
        ]);
    }

    public function create(): View
    {
        return view('roles.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $response = $this->python->post(
            '/roles/',
            $data,
            $request->session()->get('python_access_token')
        );

        if (!$response->successful()) {
            return back()
                ->withErrors([
                    'name' => $response->json('detail')
                        ?? 'Unable to create role.'
                ])
                ->withInput();
        }

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role created successfully.');
    }

    public function edit(Request $request, int $role): View
    {
        $response = $this->python->get(
            '/roles/',
            [],
            $request->session()->get('python_access_token')
        );

        abort_unless($response->successful(), $response->status());

        $selectedRole = collect($response->json())
            ->firstWhere('id', $role);

        abort_if(!$selectedRole, 404);

        return view('roles.edit', [
            'role' => $selectedRole
        ]);
    }

    public function update(
        Request $request,
        int $role
    ): RedirectResponse {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $response = $this->python->put(
            "/roles/{$role}",
            $data,
            $request->session()->get('python_access_token')
        );

        if (!$response->successful()) {
            return back()
                ->withErrors([
                    'name' => $response->json('detail')
                        ?? 'Unable to update role.'
                ])
                ->withInput();
        }

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role updated successfully.');
    }

    public function destroy(
        Request $request,
        int $role
    ): RedirectResponse {
        $response = $this->python->delete(
            "/roles/{$role}",
            $request->session()->get('python_access_token')
        );

        if (!$response->successful()) {
            return back()->withErrors([
                'delete' => $response->json('detail')
                    ?? 'Unable to delete role.'
            ]);
        }

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role deleted successfully.');
    }

    public function permissions(
        Request $request,
        int $role
    ): View {
        $token = $request->session()->get('python_access_token');

        $response = $this->python->get(
            "/roles/{$role}/permissions",
            [],
            $token
        );

        abort_unless($response->successful(), $response->status());

        $allResponse = $this->python->get(
            '/permissions/',
            [],
            $token
        );

        abort_unless($allResponse->successful(), $allResponse->status());

        return view('roles.permissions', [
            'role' => $response->json('role'),
            'assignedPermissions' => $response->json('permissions'),
            'permissions' => $allResponse->json(),
        ]);
    }

    public function updatePermissions(
        Request $request,
        int $role
    ): RedirectResponse {
        $data = $request->validate([
            'permission_ids' => ['nullable', 'array'],
            'permission_ids.*' => ['integer', 'min:1'],
        ]);

        $response = $this->python->put(
            "/roles/{$role}/permissions",
            [
                'permission_ids' => $data['permission_ids'] ?? [],
            ],
            $request->session()->get('python_access_token')
        );

        if (!$response->successful()) {
            return back()->withErrors([
                'permissions' => $response->json('detail')
                    ?? 'Unable to update role permissions.'
            ]);
        }

        return redirect()
            ->route('roles.permissions', $role)
            ->with('success', 'Role permissions updated successfully.');
    }
}
