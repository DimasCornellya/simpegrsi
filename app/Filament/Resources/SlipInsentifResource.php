<?php
// app/Filament/Resources/SlipInsentifResource.php

namespace App\Filament\Resources;

use App\Filament\Resources\SlipInsentifResource\Pages;
use App\Models\InsentifBulanan;
use BezhanSalleh\FilamentShield\Contracts\HasShieldPermissions;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class SlipInsentifResource extends Resource implements HasShieldPermissions {
    protected static ?string $model = InsentifBulanan::class;

    protected static ?string $navigationIcon  = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = 'Insentif';
    protected static ?string $navigationLabel = 'Slip Insentif';
    protected static ?string $modelLabel      = 'Slip Insentif';

    // Metode ini untuk memfilter data secara permanen
    public static function getEloquentQuery(): Builder {
        return parent::getEloquentQuery()->where('status', 'Final');
    }

    public static function form(Form $form): Form {
        // Form dibuat read-only
        return $form
            ->schema([
                Forms\Components\TextInput::make('pegawai.nama_lengkap')->disabled(),
                Forms\Components\DatePicker::make('periode')->disabled(),
                Forms\Components\TextInput::make('jumlah_insentif_bruto')->numeric()->prefix('Rp')->disabled(),
                Forms\Components\TextInput::make('total_potongan_insentif')->numeric()->prefix('Rp')->disabled(),
                Forms\Components\TextInput::make('jumlah_insentif_netto')->numeric()->prefix('Rp')->disabled(),
            ]);
    }

    public static function table(Table $table): Table {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('periode')
                    ->label('Periode')
                    ->date('F Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('pegawai.nama_lengkap')
                    ->label('Nama Pegawai')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('jumlah_insentif_bruto')
                    ->label('Insentif Bruto')
                    ->numeric(0, ',', '.')
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_potongan_insentif')
                    ->label('Total Potongan')
                    ->numeric(0, ',', '.')
                    ->sortable(),
                Tables\Columns\TextColumn::make('jumlah_insentif_netto')
                    ->label('Insentif Diterima')
                    ->numeric(0, ',', '.')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('bulan')
                    ->label('Bulan')
                    ->options([
                        '1'  => 'Januari',
                        '2'  => 'Februari',
                        '3'  => 'Maret',
                        '4'  => 'April',
                        '5'  => 'Mei',
                        '6'  => 'Juni',
                        '7'  => 'Juli',
                        '8'  => 'Agustus',
                        '9'  => 'September',
                        '10' => 'Oktober',
                        '11' => 'November',
                        '12' => 'Desember',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $data['value'] ? $query->whereMonth('periode', $data['value']) : $query;
                    }),
                SelectFilter::make('tahun')
                    ->label('Tahun')
                    ->options(function (): array {
                        return InsentifBulanan::query()
                            ->withoutGlobalScope('order')
                            ->selectRaw('YEAR(periode) as tahun')
                            ->distinct()
                            ->pluck('tahun')
                            ->sortDesc()
                            ->mapWithKeys(fn($tahun) => [$tahun => $tahun])
                            ->toArray();
                    })
                    ->query(function (Builder $query, array $data): Builder {
                        return $data['value'] ? $query->whereYear('periode', $data['value']) : $query;
                    }),
            ])
            ->defaultSort('periode', 'desc')
            ->actions([
                Action::make('detail')
                    ->label('Lihat Detail')
                    ->icon('heroicon-o-eye')
                    ->color('secondary')
                    ->modalHeading('Detail Insentif Pegawai')
                    ->modalContent(fn($record) => view('filament.modals.detail-insentif', ['insentif' => $record]))
                    ->modalSubmitAction(false),
                Action::make('cetakSlip')
                    ->label('Cetak Slip')
                    ->icon('heroicon-o-printer')
                    ->color('success')
                    ->url(fn(InsentifBulanan $record): string => route('slip-insentif.cetak', $record->id))
                    ->openUrlInNewTab(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array {
        return [
            'index' => Pages\ListSlipInsentifs::route('/'),
        ];
    }

    // Mencegah user membuat record baru dari resource ini
    public static function canCreate(): bool {
        return false;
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