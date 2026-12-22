<?php
namespace App\Filament\Resources;

use App\Filament\Resources\GajiBulananResource\Pages;
use App\Models\GajiBulanan;
use BezhanSalleh\FilamentShield\Contracts\HasShieldPermissions;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use App\Filament\Resources\GajiBulananResource\Api\Transformers\GajiBulananTransformer;

class GajiBulananResource extends Resource implements HasShieldPermissions {
    protected static ?string $model           = GajiBulanan::class;
    protected static ?string $navigationIcon  = 'heroicon-o-banknotes';
    protected static ?string $navigationGroup = 'Gaji';
    protected static ?string $navigationLabel = 'Gaji';

    public static function form(Form $form): Form {
        return $form
            ->schema([
                Forms\Components\DatePicker::make('periode')
                    ->label('Periode')
                    ->required()
                    ->default(Carbon::now()->format('Y-m-d'))
                    ->disabled(fn($context) => $context === 'edit'),
                Forms\Components\Select::make('no_induk')
                    ->relationship('pegawai', 'nama_lengkap')
                    ->label('Nama Pegawai')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->disabled(fn($context) => $context === 'edit'),
                Forms\Components\TextInput::make('gaji_pokok')
                    ->label('Gaji Pokok')
                    ->required()
                    ->numeric()
                    ->prefix('Rp') 
                    ->mask(\Filament\Support\RawJs::make(<<<'JS'
                        $money($input, ',', '.', 0)
                    JS))
                    ->stripCharacters(['.'])
                    ->dehydrateStateUsing(fn (string $state): string => str_replace('.', '', $state)),
                Forms\Components\TextInput::make('total_potongan')
                    ->label('Total Potongan')
                    ->required()
                    ->numeric()
                    ->prefix('Rp') 
                    ->mask(\Filament\Support\RawJs::make(<<<'JS'
                        $money($input, ',', '.', 0)
                    JS))
                    ->stripCharacters(['.'])
                    ->dehydrateStateUsing(fn (string $state): string => str_replace('.', '', $state)),
                Forms\Components\TextInput::make('sisa_gaji')
                    ->label('Gaji Bersih')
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
                Tables\Columns\TextColumn::make('periode')
                    ->label('Periode')
                    ->formatStateUsing(fn($state) => Carbon::parse($state)->translatedFormat('F Y'))
                    ->sortable(),
                Tables\Columns\TextColumn::make('pegawai.nama_lengkap')
                    ->label('Nama Pegawai')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('gaji_pokok')
                    ->label('Gaji Pokok')
                    ->sortable()
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.')),
                Tables\Columns\TextColumn::make('total_potongan')
                    ->label('Total Potongan')
                    ->sortable()
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.')),
                Tables\Columns\TextColumn::make('sisa_gaji')
                    ->label('Gaji Bersih')
                    ->sortable()
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.')),
            ])
            ->filters([
                //filter by pegawai
                SelectFilter::make('pegawai')
                    ->label('Nama Pegawai')
                    ->relationship('pegawai', 'nama_lengkap')
                    ->searchable()
                    ->multiple(),
                SelectFilter::make('bulan')
                    ->label('Bulan')
                    ->options([
                        '01' => 'Januari', '02'   => 'Februari', '03' => 'Maret', '04'    => 'April',
                        '05' => 'Mei', '06'       => 'Juni', '07'     => 'Juli', '08'     => 'Agustus',
                        '09' => 'September', '10' => 'Oktober', '11'  => 'November', '12' => 'Desember',
                    ])
                    ->query(function ($query, $data) {
                        if (! empty($data['value'])) {
                            return $query->whereMonth('periode', $data['value']);
                        }
                        return $query;
                    }),

                SelectFilter::make('tahun')
                    ->label('Tahun')
                    ->options(
                        collect(range(date('Y') - 5, date('Y') + 5))
                            ->mapWithKeys(fn($year) => [$year => $year])
                            ->toArray()
                    )
                    ->query(function ($query, $data) {
                        if (! empty($data['value'])) {
                            return $query->whereYear('periode', $data['value']);
                        }
                        return $query;
                    }),
            ])
            ->actions([
                Action::make('lihatDetail')
                    ->label('Lihat Detail')
                    ->icon('heroicon-o-eye')
                    ->color('secondary')
                    ->modalHeading('Detail Gaji Pegawai')
                    ->modalContent(fn($record) => view('filament.modals.detail-gaji', ['gaji' => $record]))
                    ->modalSubmitAction(false),

                Action::make('cetakSlip')
                    ->label('Cetak Slip Gaji')
                    ->icon('heroicon-o-printer')
                    ->url(fn($record) => route('slip-gaji.cetak', $record->id_gaji_bulanan))
                    ->openUrlInNewTab(),

                // Tables\Actions\EditAction::make()
                //     ->label('Ubah Gaji')
                //     ->icon('heroicon-o-pencil-square')
                //     ->color('warning'),

                Action::make('hapus')
                    ->label('Hapus')
                    ->icon('heroicon-o-trash')
                    ->color('danger')
                    ->action(function (GajiBulanan $record) {
                        $record->forceDelete();
                        \Filament\Notifications\Notification::make()
                            ->title('Gaji berhasil dihapus!')
                            ->success()
                            ->send();
                    })
                    ->requiresConfirmation(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->action(fn($records) => $records->each->forceDelete()),
                ]),
            ]);
    }

    public static function getPages(): array {
        return [
            'index'  => Pages\ListGajiBulanans::route('/'),
            // 'create' => Pages\CreateGajiBulanan::route('/create'),
            // 'edit'   => Pages\EditGajiBulanan::route('/{record}/edit'),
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

    public static function getApiTransformer()
    {
        return GajiBulananTransformer::class;
    }
}
