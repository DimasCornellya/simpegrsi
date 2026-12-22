<?php
namespace App\Filament\Resources;

use App\Filament\Resources\GajiPokokResource\Pages;
use App\Models\GajiPokok;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use BezhanSalleh\FilamentShield\Contracts\HasShieldPermissions;

class GajiPokokResource extends Resource implements HasShieldPermissions{
    protected static ?string $model = GajiPokok::class;

    protected static ?string $navigationIcon = 'heroicon-o-circle-stack';

    protected static ?string $navigationGroup = 'Master Gaji';

    protected static ?string $navigationLabel = 'Gaji Pokok';

    public static function form(Form $form): Form {
        return $form
            ->schema([
                Forms\Components\Select::make('no_induk')
                    ->relationship('pegawai', 'nama_lengkap')
                    ->required()
                    ->searchable()
                    ->label('Nama Pegawai'),
                Forms\Components\TextInput::make('gaji_pokok')
                    ->label('Gaji Pokok')
                    ->required()
                    ->numeric()
                    ->prefix('Rp') 
                    ->mask(\Filament\Support\RawJs::make(<<<'JS'
                        $money($input, ',', '.', 0)
                    JS))
                    ->stripCharacters(['.'])
                    ->dehydrateStateUsing(fn (string $state): string => str_replace('.', '', $state)),
                ]);
    }

    public static function table(Table $table): Table {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('pegawai.nama_lengkap')
                    ->searchable()
                    ->sortable()
                    ->label('Nama Pegawai'),
                Tables\Columns\TextColumn::make('gaji_pokok')
                    ->label('Gaji Pokok')
                    ->sortable()
                    ->formatStateUsing(fn($column) => 'Rp ' . number_format($column->getState(), 0, ',', '.')),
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

    public static function getRelations(): array {
        return [
            //
        ];
    }

    public static function getPages(): array {
        return [
            'index'  => Pages\ListGajiPokoks::route('/'),
            'create' => Pages\CreateGajiPokok::route('/create'),
            'edit'   => Pages\EditGajiPokok::route('/{record}/edit'),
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
