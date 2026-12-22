<?php
namespace App\Filament\Resources;

use App\Filament\Resources\TunjanganPegawaiResource\Pages;
use App\Models\TunjanganPegawai;
use BezhanSalleh\FilamentShield\Contracts\HasShieldPermissions;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TunjanganPegawaiResource extends Resource implements HasShieldPermissions {
    protected static ?string $model = TunjanganPegawai::class;

    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';

    protected static ?string $navigationGroup = 'Gaji';

    protected static ?string $navigationLabel = 'Tunjangan Pegawai';

    protected static ?string $modelLabel = 'Tunjangan Pegawai';

    public static function form(Form $form): Form {
        return $form
            ->schema([
                Forms\Components\Section::make()
                    ->schema([
                        Forms\Components\Select::make('no_induk')
                            ->relationship('pegawai', 'nama_lengkap')
                            ->label('Nama Pegawai')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Forms\Components\Select::make('id_tunjangan')
                            ->relationship('tunjangan', 'nama_tunjangan')
                            ->label('Jenis Tunjangan')
                            ->required(),

                        Forms\Components\TextInput::make('nominal_tunjangan')
                            ->label('Nominal Tunjangan')
                            ->numeric()
                            ->required()
                            ->prefix('Rp')
                            ->mask(\Filament\Support\RawJs::make(<<<'JS'
                        $money($input, ',', '.', 0)
                    JS))
                            ->stripCharacters(['.'])
                            ->dehydrateStateUsing(fn(string$state):string=>str_replace('.','',$state)),
                    ]),
            ]);
    }

    public static function table(Table $table): Table {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('pegawai.nama_lengkap')
                    ->label('Nama Pegawai')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('tunjangan.nama_tunjangan')
                    ->label('Jenis Tunjangan')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('nominal_tunjangan')
                    ->label('Nominal')
                    ->numeric(0, ',', '.')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('pegawai.nama_lengkap')
                    ->relationship('pegawai', 'nama_lengkap')
                    ->label('Pegawai')
                    ->searchable()
                    ->preload(),
                Tables\Filters\SelectFilter::make('tunjangan.nama_tunjangan')
                    ->relationship('tunjangan', 'nama_tunjangan')
                    ->label('Jenis Tunjangan'),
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
            'index'  => Pages\ListTunjanganPegawais::route('/'),
            'create' => Pages\CreateTunjanganPegawai::route('/create'),
            'edit'   => Pages\EditTunjanganPegawai::route('/{record}/edit'),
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
