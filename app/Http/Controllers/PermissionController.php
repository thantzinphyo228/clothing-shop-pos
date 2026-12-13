<?php

namespace App\Http\Controllers;

use App\Services\PythonBackendService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PermissionController extends Controller
{
    protected PythonBackendService $python;

    public function __construct(PythonBackendService $python)
    {
        $this->python = $python;
    }

    public function index(Request $request): View
    {
        $response = $this->python->get(
            '/permissions/',
            [],
            $request->session()->get('python_access_token')
        );

        abort_unless($response->successful(), $response->status());

        return view('permissions.index', [
            'permissions' => $response->json()
        ]);
    }


    public function create(): View
    {
        return view('permissions.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $response = $this->python->post(
            '/permissions/',
            $data,
            $request->session()->get('python_access_token')
        );

        if (!$response->successful()) {
            return back()
                ->withErrors([
                    'name' => $response->json('detail')
                        ?? 'Unable to create permission.'
                ])
                ->withInput();
        }

        return redirect()
            ->route('permissions.index')
            ->with('success', 'Permission created successfully.');
    }


    public function edit(
        Request $request,
        int $permission
    ): View {
        $response = $this->python->get(
            '/permissions/',
            [],
            $request->session()->get('python_access_token')
        );

        abort_unless($response->successful(), $response->status());

        $selectedPermission = collect($response->json())
            ->firstWhere('id', $permission);

        abort_if(!$selectedPermission, 404);

        return view('permissions.edit', [
            'permission' => $selectedPermission
        ]);
    }


    public function update(
        Request $request,
        int $permission
    ): RedirectResponse {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $response = $this->python->put(
            "/permissions/{$permission}",
            $data,
            $request->session()->get('python_access_token')
        );

        if (!$response->successful()) {
            return back()
                ->withErrors([
                    'name' => $response->json('detail')
                        ?? 'Unable to update permission.'
                ])
                ->withInput();
        }

        return redirect()
            ->route('permissions.index')
            ->with('success', 'Permission updated successfully.');
    }


    public function destroy(
        Request $request,
        int $permission
    ): RedirectResponse {
        $response = $this->python->delete(
            "/permissions/{$permission}",
            $request->session()->get('python_access_token')
        );

        if (!$response->successful()) {
            return back()->withErrors([
                'delete' => $response->json('detail')
                    ?? 'Unable to delete permission.'
            ]);
        }

        return redirect()
            ->route('permissions.index')
            ->with('success', 'Permission deleted successfully.');
    }

}
