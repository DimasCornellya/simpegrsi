<?php
namespace App\Filament\Resources;

use App\Filament\Resources\PemetaanPenilaiResource\Pages;
use App\Models\PemetaanPenilai;
use BezhanSalleh\FilamentShield\Contracts\HasShieldPermissions;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PemetaanPenilaiResource extends Resource implements HasShieldPermissions {
    protected static ?string $model = PemetaanPenilai::class;

    protected static ?string $navigationIcon = 'heroicon-o-circle-stack';

    protected static ?string $navigationGroup = 'Master Data';

    protected static ?string $navigationLabel = 'Pemetaan Penilaian Kinerja';

    public static function form(Form $form): Form {
        return $form
            ->schema([
                Select::make('penilai_no_induk')
                    ->label('Pilih Penilai')
                    ->relationship(name: 'penilai', titleAttribute: 'nama_lengkap')
                    ->searchable()
                    ->required(),

                Select::make('pegawai_no_induk')
                    ->label('Pilih Pegawai yang Dinilai')
                    ->relationship(name: 'pegawaiYangDinilai', titleAttribute: 'nama_lengkap')
                    ->searchable()
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('penilai.nama_lengkap')
                    ->label('Nama Penilai')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('pegawaiYangDinilai.nama_lengkap')
                    ->label('Pegawai yang Dinilai')
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([
                //filter berdasarkan nama penilai
                Tables\Filters\SelectFilter::make('penilai.nama_lengkap')
                    ->label('Nama Penilai')
                    ->preload()
                    ->searchable()
                    ->relationship('penilai', 'nama_lengkap'),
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
            'index' => Pages\ListPemetaanPenilais::route('/'),
            // 'create' => Pages\CreatePemetaanPenilai::route('/create'),
            'edit'  => Pages\EditPemetaanPenilai::route('/{record}/edit'),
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
