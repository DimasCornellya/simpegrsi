<?php
namespace App\Filament\Resources;

use App\Filament\Resources\PotonganInsentifPegawaiResource\Pages;
use App\Models\PotonganInsentif;
use App\Models\PotonganInsentifPegawai;
use BezhanSalleh\FilamentShield\Contracts\HasShieldPermissions;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PotonganInsentifPegawaiResource extends Resource implements HasShieldPermissions {
    protected static ?string $model = PotonganInsentifPegawai::class;

    protected static ?string $navigationIcon = 'heroicon-o-circle-stack';

    protected static ?string $navigationGroup = 'Potongan';

    protected static ?string $navigationLabel = 'Potongan Insentif Pegawai';

    public static function form(Form $form): Form {
        return $form
            ->schema([
                Forms\Components\Select::make('no_induk')
                    ->relationship('pegawai', 'nama_lengkap')
                    ->label('Nama Pegawai')
                    ->required()
                    ->searchable()
                    ->preload(),
                Forms\Components\Select::make('id_potongan_insentif')
                    ->relationship('potonganInsentif', 'nama_potongan_insentif')
                    ->label('Nama Potongan Insentif')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->live()
                    ->afterStateUpdated(fn($state, callable $set) =>
                        $set('jumlah_potongan_insentif', PotonganInsentif::where('id_potongan_insentif', $state)->value('default_potongan_insentif') ?? 0)
                    ),
                Forms\Components\TextInput::make('jumlah_potongan_insentif')
                    ->label('Jumlah Potongan Insentif')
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
                Tables\Columns\TextColumn::make('potonganInsentif.nama_potongan_insentif')
                    ->searchable()
                    ->sortable()
                    ->label('Nama Potongan Insentif'),
                Tables\Columns\TextColumn::make('pegawai.nama_lengkap')
                    ->searchable()
                    ->sortable()
                    ->label('Nama Pegawai'),
                Tables\Columns\TextColumn::make('jumlah_potongan_insentif')
                    ->label('Jumlah Potongan Insentif')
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
            'index'  => Pages\ListPotonganInsentifPegawais::route('/'),
            'create' => Pages\CreatePotonganInsentifPegawai::route('/create'),
            'edit'   => Pages\EditPotonganInsentifPegawai::route('/{record}/edit'),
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
