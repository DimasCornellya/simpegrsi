<?php
namespace App\Filament\Resources;

use App\Filament\Resources\PotonganInsentifResource\Pages;
use App\Models\PotonganInsentif;
use BezhanSalleh\FilamentShield\Contracts\HasShieldPermissions;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PotonganInsentifResource extends Resource implements HasShieldPermissions {
    protected static ?string $model = PotonganInsentif::class;

    protected static ?string $navigationIcon = 'heroicon-o-circle-stack';

    protected static ?string $navigationGroup = 'Master Gaji';

    protected static ?string $navigationLabel = 'Potongan Insentif Pegawai';

    public static function form(Form $form): Form {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama_potongan_insentif')
                    ->label('Nama Potongan Insentif')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('default_potongan_insentif')
                    ->label('Default Potongan Insentif')
                    ->required()
                    ->default(0)
                    ->helperText('Jika tidak ada jumlah pasti. isikan dengan 0')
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
                Tables\Columns\TextColumn::make('nama_potongan_insentif')
                    ->searchable()
                    ->sortable()
                    ->label('Nama Potongan Insentif'),
                Tables\Columns\TextColumn::make('default_potongan_insentif')
                    ->label('Jumlah Potongan Insentif')
                    ->sortable()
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

    public static function getRelations(): array {
        return [
            //
        ];
    }

    public static function getPages(): array {
        return [
            'index'  => Pages\ListPotonganInsentifs::route('/'),
            'create' => Pages\CreatePotonganInsentif::route('/create'),
            'edit'   => Pages\EditPotonganInsentif::route('/{record}/edit'),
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
