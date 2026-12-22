<?php

namespace App\Http\Controllers;

use App\Settings\KaidoSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SettingController extends Controller
{
    public function edit(Request $request, KaidoSetting $settings): Response
    {
        $user = $request->user();
        abort_unless($user->can('page_ManageSetting'), 403);

        return Inertia::render('Setting/Edit', [
            'settings' => [
                'site_name' => $settings->site_name,
                'nama_bendahara' => $settings->nama_bendahara,
                'site_active' => $settings->site_active,
                'registration_enabled' => $settings->registration_enabled,
                'login_enabled' => $settings->login_enabled,
                'password_reset_enabled' => $settings->password_reset_enabled,
                'sso_enabled' => $settings->sso_enabled,
            ],
            'can' => ['update' => $user->can('page_ManageSetting')],
        ]);
    }

    public function update(Request $request, KaidoSetting $settings): RedirectResponse
    {
        abort_unless($request->user()->can('page_ManageSetting'), 403);

        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:255'],
            'nama_bendahara' => ['required', 'string', 'max:255'],
            'site_active' => ['required', 'boolean'],
            'registration_enabled' => ['required', 'boolean'],
            'login_enabled' => ['required', 'boolean'],
            'password_reset_enabled' => ['required', 'boolean'],
            'sso_enabled' => ['required', 'boolean'],
        ]);

        foreach ($validated as $key => $value) {
            $settings->{$key} = $value;
        }
        $settings->save();

        return back();
    }
}
