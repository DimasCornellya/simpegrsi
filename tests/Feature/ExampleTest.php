<?php

it('redirects the root route to login', function () {
    \Illuminate\Support\Facades\Schema::create('settings', function (\Illuminate\Database\Schema\Blueprint $table) {
        $table->id();
        $table->string('group');
        $table->string('name');
        $table->boolean('locked')->default(false);
        $table->json('payload');
        $table->timestamps();
        $table->unique(['group', 'name']);
    });
    \Illuminate\Support\Facades\DB::table('settings')->insert(collect([
        'site_name' => 'Test', 'site_active' => true, 'registration_enabled' => false,
        'login_enabled' => true, 'password_reset_enabled' => false, 'sso_enabled' => false,
        'nama_bendahara' => 'Test',
    ])->map(fn ($value, $name) => [
        'group' => 'KaidoSetting', 'name' => $name, 'locked' => false,
        'payload' => json_encode($value), 'created_at' => now(), 'updated_at' => now(),
    ])->values()->all());

    $this->withoutMiddleware(\Filament\Http\Middleware\DispatchServingFilamentEvent::class)
        ->get('/')
        ->assertRedirect(route('filament.admin.auth.login'));
});
