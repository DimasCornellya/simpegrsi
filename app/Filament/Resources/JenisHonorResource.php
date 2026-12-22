<?php

namespace App\Filament\Resources;

use App\Filament\Resources\JenisHonorResource\Pages;
use App\Filament\Resources\JenisHonorResource\RelationManagers;
use App\Models\JenisHonor;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use BezhanSalleh\FilamentShield\Contracts\HasShieldPermissions;

class JenisHonorResource extends Resource implements HasShieldPermissions
{
    protected static ?string $model = JenisHonor::class;

    protected static ?string $navigationIcon = 'heroicon-o-circle-stack';

    protected static ?string $navigationGroup = 'Master Gaji';

    protected static ?string $navigationLabel = 'Jenis Honor';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama_jenis_honor')
                    ->required()
                    ->label('Nama Jenis Honor')
                    ->maxLength(255),
            ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_jenis_honor')
                    ->label('Nama Jenis Honor')
                    ->sortable()
                    ->searchable(),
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
            'index' => Pages\ListJenisHonors::route('/'),
            'create' => Pages\CreateJenisHonor::route('/create'),
            'edit' => Pages\EditJenisHonor::route('/{record}/edit'),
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
