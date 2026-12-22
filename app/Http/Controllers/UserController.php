<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(): Response
    {
        Gate::authorize('viewAny', User::class);
        $user = request()->user();

        return Inertia::render('User/Index', [
            'records' => User::with(['roles:name', 'pegawai:no_induk,nama_lengkap'])->latest('id')->get(),
            'employees' => Pegawai::orderBy('nama_lengkap')->get(['no_induk', 'nama_lengkap']),
            'roles' => Role::orderBy('name')->pluck('name'),
            'can' => ['create' => $user->can('create_user'), 'update' => $user->can('update_user'), 'delete' => $user->can('delete_user')],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', User::class);
        $data = $request->validate(['name' => ['required', 'string', 'max:255'], 'email' => ['required', 'email', 'max:255', 'unique:users,email'], 'password' => ['required', 'string', 'min:8'], 'no_induk' => ['required', 'exists:pegawai,no_induk'], 'role' => ['required', 'string', 'exists:roles,name']]);
        $data['password'] = bcrypt($data['password']);
        $user = User::create(collect($data)->except('role')->all());
        $user->syncRoles([$data['role']]);

        return back();
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        Gate::authorize('update', $user);
        $data = $request->validate(['name' => ['required', 'string', 'max:255'], 'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$user->id], 'no_induk' => ['required', 'exists:pegawai,no_induk'], 'role' => ['required', 'string', 'exists:roles,name'], 'password' => ['nullable', 'string', 'min:8']]);
        $user->update(collect($data)->except(['role', 'password'])->all());
        if (! empty($data['password'])) $user->password = bcrypt($data['password']);
        if (! empty($data['password'])) $user->save();
        $user->syncRoles([$data['role']]);

        return back();
    }

    public function destroy(User $user): RedirectResponse
    {
        Gate::authorize('delete', $user);
        if ($user->is(auth()->user())) return back()->withErrors(['user' => 'Anda tidak dapat menghapus akun sendiri.']);
        $user->delete();

        return back();
    }
}
