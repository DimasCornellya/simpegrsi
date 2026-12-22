<?php
namespace App\Filament\Pages;

use App\Models\PenilaianKinerja;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;

class VerifikasiPenilaian extends Page implements HasTable {
    use InteractsWithTable, HasPageShield;

    protected static ?string $navigationIcon  = 'heroicon-o-check-badge';
    protected static string $view             = 'filament.pages.verifikasi-penilaian';
    protected static ?string $title           = 'Verifikasi Penilaian Kinerja';
    protected static ?string $navigationGroup = 'Penilaian';

    // public static function shouldRegisterNavigation(): bool {
    //     return auth()->user()->hasRole('Verifikator Penilaian');
    // }

    public function table(Table $table): Table {
        return $table
            ->query(
                PenilaianKinerja::query()
                    ->where('mengetahui_no_induk', auth()->user()->no_induk)
                    ->where('status', 'Selesai')
            )
            ->columns([
                Tables\Columns\TextColumn::make('pegawai.nama_lengkap')
                    ->label('Nama Pegawai')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('penilai.nama_lengkap')
                    ->label('Nama Penilai')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('periode')
                    ->label('Periode Penilaian')
                    ->searchable()
                    ->sortable()
                    ->date('F Y'),
                Tables\Columns\TextColumn::make('total_skor_akhir')
                    ->label('Skor Akhir')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\IconColumn::make('verified_at')
                    ->label('Status Verifikasi')
                    ->boolean()
                    ->state(fn($record) => ! is_null($record->verified_at))
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('warning'),
            ])->defaultSort('created_at', 'desc')
            ->actions([
                Action::make('view_details')
                    ->label('Lihat Detail')
                    ->icon('heroicon-o-eye')
                    ->modalWidth('4xl')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup')
                    ->infolist(function (Infolist $infolist): Infolist {
                        $record            = $infolist->getRecord();
                        $detailsByCategory = $record->details()->with('item.master')->get()->groupBy('item.master.nama_kinerja');
                        $sections          = [];

                        foreach ($detailsByCategory as $categoryName => $details) {
                            $category    = $details->first()->item->master;
                            $itemEntries = [];

                            $totalCapaian   = 0;
                            $totalSkorAkhir = 0;

                            foreach ($details as $detail) {
                                $itemEntries[] = Infolists\Components\Grid::make(4)
                                    ->schema([
                                        Infolists\Components\TextEntry::make('item.nama_item')
                                            ->label('Sasaran Kinerja')
                                            ->columnSpan(2)
                                            ->default($detail->item->nama_item),
                                        Infolists\Components\TextEntry::make('sumber_data')
                                            ->default($detail->sumber_data),
                                        Infolists\Components\TextEntry::make('capaian')
                                            ->suffix('%')
                                            ->default($detail->capaian),
                                    ]);
                                $totalCapaian += $detail->capaian;
                                $totalSkorAkhir += $detail->skor_akhir;
                            }

                            $rataRata    = count($details) > 0 ? $totalCapaian / count($details) : 0;
                            $jumlahNilai = ($rataRata / 100) * $category->bobot;

                            $itemEntries[] = Infolists\Components\Grid::make(2)
                                ->schema([
                                    Infolists\Components\TextEntry::make('rata_rata')
                                        ->label('Rata-rata Capaian Kinerja')
                                        ->default(number_format($rataRata, 2) . '%'),
                                    Infolists\Components\TextEntry::make('jumlah_nilai')
                                        ->label('Jumlah Nilai Berdasarkan Bobot')
                                        ->default(number_format($jumlahNilai, 2) . '%'),
                                ]);

                            $sections[] = Infolists\Components\Section::make($categoryName . ' (' . $category->bobot . '%)')
                                ->schema($itemEntries);
                        }

                        $sections[] = Infolists\Components\Section::make('Ringkasan')
                            ->schema([
                                Infolists\Components\TextEntry::make('total_skor_akhir')
                                    ->label('JUMLAH NILAI KINERJA (TOTAL)')
                                    ->suffix('%'),
                                Infolists\Components\TextEntry::make('catatan_sanggahan')
                                    ->label('Sanggahan Pegawai'),
                            ]);

                        return $infolist->schema($sections);
                    }),
                Action::make('verifikasi')
                    ->label('Verifikasi')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn($record) => is_null($record->verified_at))
                    ->requiresConfirmation()
                    ->modalHeading('Verifikasi Penilaian?')
                    ->modalDescription('Setelah diverifikasi, QR code akan dibuat dan tindakan ini tidak dapat dibatalkan.')
                    ->action(function (PenilaianKinerja $record) {
                        $record->update([
                            'verified_at' => now(),
                        ]);
                        Notification::make()->title('Penilaian berhasil diverifikasi')->success()->send();
                    }),

                // --- PERUBAHAN UTAMA: Aksi Cetak ---
                Action::make('print')
                    ->label('Cetak')
                    ->icon('heroicon-o-printer')
                    ->color('info')
                    ->url(fn(PenilaianKinerja $record): string => route('penilaian.print', $record))
                    ->openUrlInNewTab(),
            ]);
    }
}
