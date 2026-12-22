<?php

namespace App\Filament\Pages;

use App\Settings\KaidoSetting;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Forms;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Pages\SettingsPage;

class ManageSetting extends SettingsPage
{
    use HasPageShield;
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static string $settings = KaidoSetting::class;

    protected static ?string $navigationGroup = 'Sistem';
    protected static ?string $navigationLabel = 'Pengaturan Aplikasi';

    protected static ?int $navigationSort = 3;

    public function getTitle(): string
    {
        return 'Pengaturan Aplikasi';
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Pengaturan Aplikasi')->columns(1)->schema([
                    TextInput::make('site_name')
                        ->label('Nama Aplikasi')
                        ->required(),
                    TextInput::make('nama_bendahara')
                        ->label('Nama Bendahara')
                        ->required(),
                    Toggle::make('site_active')
                        ->label('Aplikasi Aktif'),
                    Toggle::make('registration_enabled')
                        ->label('Pendaftaran Pengguna Aktif'),
                    Toggle::make('password_reset_enabled')
                        ->label('Reset Password Aktif'),
                    Toggle::make('sso_enabled')
                        ->label('SSO Aktif'),
                ]),
            ]);
    }
}
