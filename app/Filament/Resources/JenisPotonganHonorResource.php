<?php

namespace App\Filament\Resources;

use App\Filament\Resources\JenisPotonganHonorResource\Pages;
use App\Filament\Resources\JenisPotonganHonorResource\RelationManagers;
use App\Models\JenisPotonganHonor;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use BezhanSalleh\FilamentShield\Contracts\HasShieldPermissions;

class JenisPotonganHonorResource extends Resource implements HasShieldPermissions
{
    protected static ?string $model = JenisPotonganHonor::class;

    protected static ?string $navigationIcon = 'heroicon-o-circle-stack';

    protected static ?string $navigationGroup = 'Master Gaji';

    protected static ?string $navigationLabel = 'Potongan Honor Pegawai';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama_jenis_potongan_honor')
                    ->label('Nama Jenis Potongan Honor')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('default_jumlah')
                    ->label('Default Jumlah')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->prefix('Rp') 
                    ->mask(\Filament\Support\RawJs::make(<<<'JS'
                        $money($input, ',', '.', 0)
                    JS))
                    ->stripCharacters(['.'])
                    ->dehydrateStateUsing(fn (string $state): string => str_replace('.', '', $state)),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_jenis_potongan_honor')
                    ->label('Nama Jenis Potongan Honor')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('default_jumlah')
                    ->label('Default Jumlah')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.')),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
   Tables\Actions\DeleteAction::make(),

            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListJenisPotonganHonors::route('/'),
            'create' => Pages\CreateJenisPotonganHonor::route('/create'),
            'edit' => Pages\EditJenisPotonganHonor::route('/{record}/edit'),
        ];
    }

    public static function getPermissionPrefixes(): array {
        return [
            'view',
            'view_any',
            'create',
            'update',
            'delete',
            'delete_any',
        ];
    }
}
