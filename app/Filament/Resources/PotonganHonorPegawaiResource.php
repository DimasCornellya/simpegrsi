<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PotonganHonorPegawaiResource\Pages;
use App\Filament\Resources\PotonganHonorPegawaiResource\RelationManagers;
use App\Models\PotonganHonorPegawai;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use BezhanSalleh\FilamentShield\Contracts\HasShieldPermissions;

class PotonganHonorPegawaiResource extends Resource implements HasShieldPermissions
{
    protected static ?string $model = PotonganHonorPegawai::class;

    protected static ?string $navigationIcon = 'heroicon-o-circle-stack';

    protected static ?string $navigationGroup = 'Potongan';

    protected static ?string $navigationLabel = 'Potongan Honor Pegawai';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('id_jenis_potongan_honor')
                    ->label('Jenis Potongan Honor')
                    ->relationship('jenisPotonganHonor', 'nama_jenis_potongan_honor')
                    ->required()
                    ->searchable()
                    ->preload(),
                Forms\Components\Select::make('no_induk')
                    ->label('Nama Pegawai')
                    ->relationship('pegawai', 'nama_lengkap')
                    ->required()
                    ->searchable()
                    ->preload(),
                Forms\Components\TextInput::make('jumlah_potongan_honor')
                    ->label('Jumlah Potongan Honor')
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

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('jenisPotonganHonor.nama_jenis_potongan_honor')
                    ->label('Jenis Potongan Honor')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('pegawai.nama_lengkap')
                    ->label('Nama Pegawai')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('jumlah_potongan_honor')
                    ->label('Jumlah Potongan Honor')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.')),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('no_induk')
                    ->relationship('pegawai', 'nama_lengkap')
                    ->searchable()
                    ->preload()
                    ->label('Nama Pegawai'),
                Tables\Filters\SelectFilter::make('id_jenis_potongan_honor')
                    ->relationship('jenisPotonganHonor', 'nama_jenis_potongan_honor')
                    ->searchable()
                    ->preload()
                    ->label('Jenis Potongan Honor'),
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
            'index' => Pages\ListPotonganHonorPegawais::route('/'),
            'create' => Pages\CreatePotonganHonorPegawai::route('/create'),
            'edit' => Pages\EditPotonganHonorPegawai::route('/{record}/edit'),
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
