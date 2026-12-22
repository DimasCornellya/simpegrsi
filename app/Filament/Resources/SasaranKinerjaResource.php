<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SasaranKinerjaResource\Pages;
use App\Filament\Resources\SasaranKinerjaResource\RelationManagers;
use App\Filament\Resources\SasaranKinerjaResource\RelationManagers\ItemsRelationManager; 
use App\Models\MasterSasaranKinerja;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use BezhanSalleh\FilamentShield\Contracts\HasShieldPermissions;

class SasaranKinerjaResource extends Resource implements HasShieldPermissions
{
    protected static ?string $model = MasterSasaranKinerja::class;

    protected static ?string $navigationIcon = 'heroicon-o-circle-stack';

    protected static ?string $navigationGroup = 'Master Data';

    protected static ?string $navigationLabel = 'Sasaran Kinerja';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama_kinerja')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('bobot')
                    ->required()
                    ->numeric()
                    ->suffix('%'),
                Forms\Components\Textarea::make('deskripsi')
                    ->columnSpan('full'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_kinerja')
                    ->label('Nama Sasaran Kinerja')
                    ->searchable(),
                Tables\Columns\TextColumn::make('bobot')
                    ->numeric()
                    ->label('Bobot')
                    ->suffix('%')
                    ->sortable(),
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
            ItemsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSasaranKinerjas::route('/'),
            'create' => Pages\CreateSasaranKinerja::route('/create'),
            'edit' => Pages\EditSasaranKinerja::route('/{record}/edit'),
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
