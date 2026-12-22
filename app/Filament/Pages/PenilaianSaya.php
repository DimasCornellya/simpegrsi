<?php

namespace App\Filament\Pages;

use App\Models\PenilaianKinerja;
use Filament\Forms\Components\Textarea;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;

class PenilaianSaya extends Page implements HasTable
{
    use InteractsWithTable, HasPageShield;

    protected static ?string $navigationIcon = 'heroicon-o-user-circle';
    protected static string $view = 'filament.pages.penilaian-saya';
    protected static ?string $title = 'Riwayat Penilaian Kinerja';
    protected static ?string $navigationGroup = 'Penilaian';
    protected static ?int $navigationSort = -100;

    // public static function shouldRegisterNavigation(): bool
    // {
    //     return auth()->user()->hasRole('Pegawai');
    // }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                PenilaianKinerja::query()->where('pegawai_no_induk', auth()->user()->no_induk)
            )
            ->columns([
                Tables\Columns\TextColumn::make('periode'),
                Tables\Columns\TextColumn::make('penilai.nama_lengkap')->label('Dinilai oleh'),
                Tables\Columns\TextColumn::make('total_skor_akhir')->label('Skor Akhir'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Draft' => 'gray',
                        'Menunggu Sanggahan' => 'warning',
                        'Selesai' => 'success',
                    }),
            ])
            ->defaultSort('tanggal_penilaian', 'desc')
            ->actions([
                Action::make('print')
                    ->label('Cetak')
                    ->icon('heroicon-o-printer')
                    ->color('info')
                    ->url(fn (PenilaianKinerja $record): string => route('penilaian.print', $record))
                    ->openUrlInNewTab()
                    ->visible(fn ($record) => $record->status === 'Selesai'),
                Action::make('view_details')
                    ->label('Lihat Detail')
                    ->icon('heroicon-o-eye')
                    ->modalWidth('4xl')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup')
                    ->infolist(function (Infolist $infolist): Infolist {
                        $record = $infolist->getRecord();
                        $detailsByCategory = $record->details()->with('item.master')->get()->groupBy('item.master.nama_kinerja');
                        $sections = [];

                        foreach ($detailsByCategory as $categoryName => $details) {
                            $category = $details->first()->item->master;
                            $itemEntries = [];
                            
                            $totalCapaian = 0;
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
                            
                            $rataRata = count($details) > 0 ? $totalCapaian / count($details) : 0;
                            $jumlahNilai = $totalSkorAkhir / count($details);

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
                                    ->label('Sanggahan Anda'),
                            ]);

                        return $infolist->schema($sections);
                    }),
                    
                Action::make('ajukan_sanggahan')
                    ->label('Ajukan Sanggahan')
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->color('warning')
                    ->visible(fn ($record) => $record->status === 'Menunggu Sanggahan')
                    ->form([
                        Textarea::make('catatan_sanggahan')
                            ->label('Tuliskan Sanggahan atau Tanggapan Anda')
                            ->helperText('Tanggapan Anda akan dikirimkan kembali kepada penilai untuk ditinjau.')
                            ->required(),
                    ])
                    ->action(function ($record, array $data) {
                        $record->update([
                            'catatan_sanggahan' => $data['catatan_sanggahan'],
                            'status' => 'Menunggu Sanggahan',
                        ]);

                        Notification::make()
                            ->title('Sanggahan berhasil dikirim')
                            ->success()
                            ->send();
                    }),
            ]);
    }
}
