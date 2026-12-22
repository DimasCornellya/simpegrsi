<?php
// app/Filament/Resources/SlipHonorResource.php

namespace App\Filament\Resources;

use App\Filament\Resources\SlipHonorResource\Pages;
use App\Models\SlipHonor;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use BezhanSalleh\FilamentShield\Contracts\HasShieldPermissions;

class SlipHonorResource extends Resource implements HasShieldPermissions
{
    protected static ?string $model = SlipHonor::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = 'Honor';
    protected static ?string $navigationLabel = 'Slip Honor';
    protected static ?string $modelLabel = 'Slip Honor';

    public static function form(Form $form): Form
    {
        // Form sengaja dibuat read-only karena data ini adalah hasil finalisasi
        return $form
            ->schema([
                Forms\Components\TextInput::make('pegawai.nama_lengkap')->disabled(),
                Forms\Components\DatePicker::make('periode')->disabled(),
                Forms\Components\TextInput::make('total_honor_bruto')->numeric()->prefix('Rp')->disabled(),
                Forms\Components\TextInput::make('total_potongan_honor')->numeric()->prefix('Rp')->disabled(),
                Forms\Components\TextInput::make('total_honor_netto')->numeric()->prefix('Rp')->disabled(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('periode')
                    ->label('Periode')
                    ->formatStateUsing(fn($state) => Carbon::parse($state)->translatedFormat('F Y'))
                    ->sortable(),
                Tables\Columns\TextColumn::make('pegawai.nama_lengkap')
                    ->label('Nama Pegawai')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_honor_bruto')
                    ->label('Total Bruto')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.')),
                Tables\Columns\TextColumn::make('total_potongan_honor')
                    ->label('Total Potongan')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.')),
                Tables\Columns\TextColumn::make('total_honor_netto')
                    ->label('Total Netto')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.')),
            ])
            ->filters([
                SelectFilter::make('bulan')
                    ->label('Bulan')
                    ->options([
                        '1' => 'Januari',
                        '2' => 'Februari',
                        '3' => 'Maret',
                        '4' => 'April',
                        '5' => 'Mei',
                        '6' => 'Juni',
                        '7' => 'Juli',
                        '8' => 'Agustus',
                        '9' => 'September',
                        '10' => 'Oktober',
                        '11' => 'November',
                        '12' => 'Desember',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $data['value'] ? $query->whereMonth('periode', $data['value']) : $query;
                    }),
                SelectFilter::make('tahun')
                    ->label('Tahun')
                    ->options(
                        SlipHonor::query()
                            ->selectRaw('YEAR(periode) as tahun')
                            ->distinct()
                            ->pluck('tahun', 'tahun')
                            ->sortDesc()
                    )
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
                    ->modalHeading('Detail Honor Pegawai')
                    ->modalContent(fn($record) => view('filament.modals.detail-honor', ['honor' => $record]))
                    ->modalSubmitAction(false),
                    
                Action::make('cetakSlipHonor')
                    ->label('Cetak Slip')
                    ->icon('heroicon-o-printer')
                    ->color('success')
                    ->url(fn(SlipHonor $record): string => route('slip-honor.cetak', $record->id_slip_honor))
                    ->openUrlInNewTab(),
                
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
            'index' => Pages\ListSlipHonors::route('/'),
            // Kita tidak perlu halaman create/edit karena data ini dibuat dari halaman Proses Finalisasi
            // 'create' => Pages\CreateSlipHonor::route('/create'),
            // 'edit' => Pages\EditSlipHonor::route('/{record}/edit'),
        ];
    }

    // Metode ini mencegah user membuat record baru dari resource ini
    public static function canCreate(): bool
    {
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