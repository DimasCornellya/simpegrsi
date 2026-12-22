<?php
namespace App\Filament\Resources;

use App\Filament\Resources\PotonganResource\Pages;
use App\Models\Potongan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use BezhanSalleh\FilamentShield\Contracts\HasShieldPermissions;

class PotonganResource extends Resource implements HasShieldPermissions {
    protected static ?string $model = Potongan::class;

    protected static ?string $navigationIcon = 'heroicon-o-circle-stack';

    protected static ?string $navigationGroup = 'Master Gaji';

    protected static ?string $navigationLabel = 'Potongan Gaji Pegawai';

    public static function form(Form $form): Form {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama_potongan')
                    ->required()
                    ->label('Nama Potongan'),
                Forms\Components\TextInput::make('default_jumlah')
                    ->label('Default')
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
                Tables\Columns\TextColumn::make('nama_potongan')
                    ->searchable()
                    ->sortable()
                    ->label('Nama Potongan'),
                Tables\Columns\TextColumn::make('default_jumlah')
                    ->label('Jumlah Default')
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
            'index'  => Pages\ListPotongans::route('/'),
            'create' => Pages\CreatePotongan::route('/create'),
            'edit'   => Pages\EditPotongan::route('/{record}/edit'),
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
