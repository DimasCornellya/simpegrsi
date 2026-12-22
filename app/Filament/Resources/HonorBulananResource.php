<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HonorBulananResource\Pages;
use App\Models\HonorBulanan;
use App\Models\SlipHonor;
use BezhanSalleh\FilamentShield\Contracts\HasShieldPermissions;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class HonorBulananResource extends Resource implements HasShieldPermissions
{
    protected static ?string $model = HonorBulanan::class;

    protected static ?string $navigationIcon = 'heroicon-o-circle-stack';
    protected static ?string $navigationGroup = 'Honor';
    protected static ?string $navigationLabel = 'Honor Bulanan';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('id_jenis_honor')
                    ->relationship('jenisHonor', 'nama_jenis_honor')
                    ->label('Jenis Honor')
                    ->required(),
                Forms\Components\Select::make('no_induk')
                    ->relationship('pegawai', 'nama_lengkap')
                    ->label('Nama Pegawai')
                    ->required()
                    ->searchable()
                    ->preload(),
                Forms\Components\DatePicker::make('periode')
                    ->label('Periode')
                    ->required()
                    ->default(now()),
                Forms\Components\TextInput::make('jumlah_honor_bruto')
                    ->label('Jumlah Honor Bruto')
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
                Tables\Columns\TextColumn::make('periode')
                    ->label('Periode')
                    ->formatStateUsing(fn($state) => Carbon::parse($state)->translatedFormat('F Y'))
                    ->sortable(),
                Tables\Columns\TextColumn::make('pegawai.nama_lengkap')
                    ->label('Nama Pegawai')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('jenisHonor.nama_jenis_honor')
                    ->label('Jenis Honor')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('jumlah_honor_bruto')
                    ->label('Honor Bruto')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Draft' => 'warning',
                        'Final' => 'success',
                    }),
            ])
            ->filters([
                SelectFilter::make('bulan')
                    ->label('Bulan')
                    ->options([
                        '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
                        '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
                        '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember',
                    ])
                    ->query(fn ($query, $data) => !empty($data['value']) ? $query->whereMonth('periode', $data['value']) : $query),

                SelectFilter::make('tahun')
                    ->label('Tahun')
                    ->options(collect(range(date('Y') - 5, date('Y')))->mapWithKeys(fn($year) => [$year => $year])->toArray())
                    ->query(fn ($query, $data) => !empty($data['value']) ? $query->whereYear('periode', $data['value']) : $query),

                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'Draft' => 'Draft',
                        'Final' => 'Final',
                    ])
                    ->query(fn ($query, $data) => !empty($data['value']) ? $query->where('status', $data['value']) : $query),
            ])
            ->actions([
                // Action::make('lihatDetail')
                //     ->label('Lihat Detail')
                //     ->icon('heroicon-o-eye')
                //     ->color('secondary')
                //     ->modalHeading('Detail Honor Pegawai')
                //     ->modalContent(fn($record) => view('filament.modals.detail-honor', ['honor' => $record]))
                //     ->modalSubmitAction(false),

                // Action::make('cetakSlip')
                //     ->label('Cetak Slip Honor')
                //     ->icon('heroicon-o-printer')
                //     ->color('success')
                //     ->url(fn($record) => route('slip-honor.cetak', $record->id))
                //     ->openUrlInNewTab()
                //     ->visible(fn($record) => $record->status === 'Final'),

                Action::make('hapus')
                    ->label('Hapus')
                    ->icon('heroicon-o-trash')
                    ->color('danger')
                    ->action(fn (HonorBulanan $record) => $record->delete())
                    ->requiresConfirmation(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListHonorBulanans::route('/'),
            'create' => Pages\CreateHonorBulanan::route('/create'),
            // Halaman edit sengaja tidak diaktifkan agar perubahan terkontrol melalui halaman proses
            // 'edit'   => Pages\EditHonorBulanan::route('/{record}/edit'),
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