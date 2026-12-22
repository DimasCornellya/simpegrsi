<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index(): Response
    {
        Gate::authorize('viewAny', Role::class);
        $user = request()->user();
        $permissions = Permission::orderBy('name')->pluck('name')->groupBy(fn ($name) => explode('_', $name)[0])->map(fn ($names) => $names->values());

        return Inertia::render('Role/Index', ['records' => Role::with('permissions:name')->orderBy('name')->get(), 'permissions' => $permissions, 'can' => ['create' => $user->can('create_role'), 'update' => $user->can('update_role'), 'delete' => $user->can('delete_role')]]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Role::class);
        $data = $request->validate(['name' => ['required', 'string', 'max:255', 'unique:roles,name'], 'permissions' => ['nullable', 'array'], 'permissions.*' => ['string', 'exists:permissions,name']]);
        $role = Role::create(['name' => $data['name'], 'guard_name' => 'web']);
        $role->syncPermissions($data['permissions'] ?? []);

        return back();
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        Gate::authorize('update', $role);
        $data = $request->validate(['name' => ['required', 'string', 'max:255', 'unique:roles,name,'.$role->id], 'permissions' => ['nullable', 'array'], 'permissions.*' => ['string', 'exists:permissions,name']]);
        $role->update(['name' => $data['name']]);
        $role->syncPermissions($data['permissions'] ?? []);

        return back();
    }

    public function destroy(Role $role): RedirectResponse
    {
        Gate::authorize('delete', $role);
        $role->delete();

        return back();
    }
}
