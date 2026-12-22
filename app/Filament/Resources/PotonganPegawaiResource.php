<?php
namespace App\Filament\Resources;

use App\Filament\Resources\PotonganPegawaiResource\Pages;
use App\Models\Potongan;
use App\Models\PotonganPegawai;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use BezhanSalleh\FilamentShield\Contracts\HasShieldPermissions;

class PotonganPegawaiResource extends Resource implements HasShieldPermissions {
    protected static ?string $model = PotonganPegawai::class;

    protected static ?string $navigationIcon = 'heroicon-o-circle-stack';

    protected static ?string $navigationGroup = 'Potongan';

    protected static ?string $navigationLabel = 'Potongan Gaji Pegawai';

    public static function form(Form $form): Form {
        return $form
            ->schema([
                Forms\Components\Select::make('no_induk')
                    ->relationship('pegawai', 'nama_lengkap')
                    ->required()
                    ->searchable()
                    ->label('Nama Pegawai'),
                Forms\Components\Select::make('id_potongan')
                    ->relationship('potongan', 'nama_potongan')
                    ->required()
                    ->label('Potongan')
                    ->live()
                    ->afterStateUpdated(fn($state, callable $set) =>
                        $set('jumlah', Potongan::where('id_potongan', $state)->value('default_jumlah') ?? 0)
                    ),
                Forms\Components\TextInput::make('jumlah')
                    ->label('Jumlah')
                    ->required()
                    ->numeric()
                    ->prefix('Rp') 
                    ->mask(\Filament\Support\RawJs::make(<<<'JS'
                        $money($input, ',', '.', 0)
                    JS))
                    ->stripCharacters(['.'])
                    ->dehydrateStateUsing(fn (string $state): string => str_replace('.', '', $state)),
            ])->columns(1);
    }

    public static function table(Table $table): Table {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('pegawai.nama_lengkap')
                    ->searchable()
                    ->sortable()
                    ->label('Nama Pegawai'),
                Tables\Columns\TextColumn::make('potongan.nama_potongan')
                    ->searchable()
                    ->sortable()
                    ->label('Potongan'),
                Tables\Columns\TextColumn::make('jumlah')
                    ->label('Jumlah')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.')),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('no_induk')
                    ->relationship('pegawai', 'nama_lengkap')
                    ->searchable()
                    ->preload()
                    ->label('Nama Pegawai'),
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
            'index'  => Pages\ListPotonganPegawais::route('/'),
            'create' => Pages\CreatePotonganPegawai::route('/create'),
            'edit'   => Pages\EditPotonganPegawai::route('/{record}/edit'),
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
