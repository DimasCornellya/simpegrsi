<?php
namespace App\Filament\Resources;

use App\Filament\Resources\PenilaianKinerjaResource\Pages;
use App\Models\ItemSasaranKinerja;
use App\Models\MasterSasaranKinerja;
use App\Models\Pegawai;
use App\Models\PenilaianKinerja;
use BezhanSalleh\FilamentShield\Contracts\HasShieldPermissions;
use Filament\Forms;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Wizard;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Infolists;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PenilaianKinerjaResource extends Resource implements HasShieldPermissions {
    protected static ?string $model           = PenilaianKinerja::class;
    protected static ?string $navigationIcon  = 'heroicon-o-chart-bar-square';
    protected static ?string $navigationGroup = 'Penilaian';
    protected static ?string $navigationLabel = 'Penilaian Kinerja';

    public static function getEloquentQuery(): Builder {
        if (auth()->user()->hasRole('super_admin')) {
            return parent::getEloquentQuery();
        } elseif (auth()->user()->hasRole('Admin SDM')) {
            return parent::getEloquentQuery();
        } elseif (auth()->user()->hasRole('Pegawai')) {
            return parent::getEloquentQuery()->where('penilai_no_induk', auth()->user()->no_induk);
        }
        return parent::getEloquentQuery()->where('penilai_no_induk', auth()->user()->no_induk);
    }

    public static function form(Form $form): Form {
        return $form->schema([
            Wizard::make([
                Wizard\Step::make('Pengaturan & Pemilihan Item Penilaian')
                    ->schema([
                        Forms\Components\Section::make('Informasi Umum')->schema([
                            Forms\Components\Select::make('pegawai_no_induk')
                                ->label('Pegawai yang Dinilai')
                                ->options(function () {
                                    $penilaiNoInduk = auth()->user()->no_induk;
                                    return Pegawai::whereHas('dinilaiOleh', function ($query) use ($penilaiNoInduk) {
                                        $query->where('penilai_no_induk', $penilaiNoInduk);
                                    })->pluck('nama_lengkap', 'no_induk');
                                })->searchable()->required(),
                            Forms\Components\Select::make('bulan_penilaian')
                                ->label('Bulan')
                                ->options(['01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April', '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus', '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'])
                                ->default(now()->format('m'))->required(),
                            Forms\Components\Select::make('tahun_penilaian')
                                ->label('Tahun')
                                ->options(fn() => array_combine($years = range(now()->year + 1, now()->year - 5), $years))
                                ->default(now()->year)->required(),
                            Forms\Components\DatePicker::make('tanggal_penilaian')->default(now())->required(),
                            Forms\Components\Select::make('mengetahui_no_induk')->relationship('mengetahui', 'nama_lengkap')->searchable(),
                        ])->columns(5),
                        Forms\Components\Section::make('Pilih Item Kinerja yang Relevan')
                            ->schema([
                                Forms\Components\Tabs::make('Kategori Kinerja')->tabs(function (): array {
                                    $categories = MasterSasaranKinerja::with('items.bidang')->get();
                                    $tabs       = [];
                                    foreach ($categories as $category) {
                                        $itemCheckboxes = $category->items->map(fn($item) => Forms\Components\Checkbox::make("selected_items.{$item->id}")->label($item->nama_item . ' ( ' . ($item->bidang->nama_bidang ?? 'Tidak ada bidang') . ' )'))->all();
                                        $tabs[]         = Forms\Components\Tabs\Tab::make($category->nama_kinerja)
                                            ->schema([
                                                Forms\Components\Placeholder::make('deskripsi_kategori')
                                                    ->label('Deskripsi :')
                                                    ->content($category->deskripsi ?? 'Tidak ada deskripsi.')
                                                    ->columnSpanFull(),
                                                Forms\Components\Grid::make(2)->schema(
                                                    $category->items
                                                        ->filter(function ($item) {
                                                            if (is_null($item->id_bidang)) {
                                                                return true;
                                                            }

                                                            $userBidang = auth()->user()->pegawai->id_bidang ?? null;
                                                            return $item->id_bidang === $userBidang;
                                                        })
                                                        ->map(fn($item) => Forms\Components\Checkbox::make("selected_items.{$item->id}")
                                                                ->label($item->nama_item . ' ( ' . ($item->bidang->nama_bidang ?? 'Semua Bidang') . ' )'))
                                                        ->all()
                                                ),
                                            ]);
                                    }
                                    return $tabs;
                                }),
                                Forms\Components\Hidden::make('selected_items')->live(),
                            ]),
                    ]),
                Wizard\Step::make('Pengisian Capaian dan Skor')
                    ->schema(function (Get $get): array {
                        $selectedItems   = $get('selected_items');
                        $selectedItemIds = is_array($selectedItems) ? array_keys(array_filter($selectedItems)) : [];
                        if (empty($selectedItemIds)) {
                            return [Placeholder::make('no_items_selected')->content('Silakan kembali dan pilih setidaknya satu item kinerja.')];
                        }

                        $items  = ItemSasaranKinerja::with('master')->whereIn('id', $selectedItemIds)->get();
                        $fields = [];

                        foreach ($items->groupBy('master.id') as $categoryId => $categoryItems) {
                            $category   = $categoryItems->first()->master;
                            $itemFields = [];
                            foreach ($categoryItems as $item) {
                                $itemFields[] = Grid::make(3)->schema([
                                    Forms\Components\TextInput::make("sumber_data.{$item->id}")->label($item->nama_item)->placeholder('Sumber Data')->default($item->sumber_data)->helperText($item->deskripsi),
                                    Forms\Components\TextInput::make("details.{$item->id}")->label("Capaian")->placeholder('Capaian (%)')->numeric()->required()->live(onBlur: true)->afterStateUpdated(fn(Get $get, Set $set) => self::calculateScores($get, $set)),
                                    Forms\Components\TextInput::make("skor_akhir_item_{$item->id}")->label("Skor Akhir")->placeholder('Skor Akhir')->numeric()->readOnly()->suffix('%'),
                                ]);
                            }
                            $itemFields[] = Grid::make(2)->schema([
                                Forms\Components\TextInput::make("rata_capaian_cat_{$categoryId}")->label('Rata-Rata Capaian Kinerja')->readOnly()->numeric()->suffix('%'),
                                Forms\Components\TextInput::make("jumlah_bobot_cat_{$categoryId}")->label('Jumlah Nilai Berdasarkan Bobot')->readOnly()->numeric()->suffix('%'),
                            ]);
                            $fields[] = Forms\Components\Section::make($category->nama_kinerja . ' (' . $category->bobot . '%)')->schema($itemFields)->compact()->collapsible();
                        }

                        $fields[] = Forms\Components\TextInput::make('total_skor_akhir')->label('JUMLAH NILAI KINERJA (TOTAL)')->readOnly()->numeric()->suffix('%');

                        $fields[] = Forms\Components\Section::make('Status Penilaian')
                            ->schema([
                                Forms\Components\Select::make('status')
                                    ->label('Status Penilaian')
                                    ->options(function (Get $get) {
                                        $baseOptions = [
                                            'Draft'              => 'Draft',
                                            'Menunggu Sanggahan' => 'Kirim ke Pegawai',
                                        ];

                                        $catatanSanggahan = $get('catatan_sanggahan');
                                        if (! is_null($catatanSanggahan) && $catatanSanggahan !== '') {
                                            $baseOptions['Selesai'] = 'Selesai';
                                        }

                                        return $baseOptions;
                                    })
                                    ->required(),
                            ])->columns(1);

                        return $fields;
                    }),
            ])->columnSpan('full'),
        ]);
    }

    public static function table(Table $table): Table {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('tanggal_penilaian')->label('Tanggal Penilaian')->date('d-m-Y')->sortable(),
                Tables\Columns\TextColumn::make('pegawai.nama_lengkap')->label('Nama Pegawai')->searchable(),
                Tables\Columns\TextColumn::make('periode')->searchable()->formatStateUsing(function ($record) {
                    $bulanNames   = ['01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April', '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus', '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'];
                    $periodeParts = explode('-', $record->periode);
                    if (count($periodeParts) === 2) {
                        return ($bulanNames[$periodeParts[1]] ?? $periodeParts[1]) . ' ' . $periodeParts[0];
                    }
                    return $record->periode;
                }),
                Tables\Columns\TextColumn::make('total_skor_akhir')->label('Skor Akhir')->numeric()->sortable(),
                Tables\Columns\TextColumn::make('status')->badge(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'Draft'              => 'Draft',
                        'Menunggu Sanggahan' => 'Kirim ke Pegawai',
                        'Selesai'            => 'Selesai',
                    ]),
            ])
            ->actions([
                Tables\Actions\Action::make('lihat_sanggahan')
                    ->label('Lihat Sanggahan')
                    ->icon('heroicon-o-chat-bubble-bottom-center-text')
                    ->color('warning')
                    ->visible(fn($record) => $record->status === 'Menunggu Sanggahan')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup')
                    ->infolist([
                        Infolists\Components\TextEntry::make('pegawai.nama_lengkap')
                            ->label('Sanggahan dari'),
                        Infolists\Components\TextEntry::make('catatan_sanggahan')
                            ->label('Isi Sanggahan')
                            ->columnSpanFull(),
                    ]),
                Tables\Actions\Action::make('print')
                    ->label('Cetak')
                    ->icon('heroicon-o-printer')
                    ->color('info')
                    ->url(fn(PenilaianKinerja $record): string => route('penilaian.print', $record))
                    ->openUrlInNewTab(),

                Tables\Actions\Action::make('selesaikan')
                    ->label('Selesaikan')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn($record) => $record->status === 'Menunggu Sanggahan' && ! empty($record->catatan_sanggahan))
                    ->requiresConfirmation()
                    ->modalHeading('Selesaikan Penilaian')
                    ->modalDescription('Apakah Anda yakin ingin menyelesaikan penilaian ini?')
                    ->action(function ($record) {
                        $record->update(['status' => 'Selesai']);
                    })
                    ->successNotificationTitle('Penilaian berhasil diselesaikan'),

                Tables\Actions\EditAction::make(),
            ])
            ->defaultSort('tanggal_penilaian', 'desc')
            ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])]);
    }

    public static function getPages(): array {
        return [
            'index'  => Pages\ListPenilaianKinerjas::route('/'),
            'create' => Pages\CreatePenilaianKinerja::route('/create'),
            'edit'   => Pages\EditPenilaianKinerja::route('/{record}/edit'),
        ];
    }

    public static function calculateScores(Get $get, Set $set): void {
        $selectedItems   = $get('selected_items');
        $selectedItemIds = is_array($selectedItems) ? array_keys(array_filter($selectedItems)) : [];
        $details         = $get('details');
        if (empty($selectedItemIds)) {
            $set('total_skor_akhir', 0);
            return;
        }

        $items = ItemSasaranKinerja::with('master')->whereIn('id', $selectedItemIds)->get();

        // --- LOGIKA KALKULASI BARU SESUAI RUMUS ---
        $capaianPerCategory = [];

        // 1. Hitung skor per item DAN kumpulkan capaian per kategori
        foreach ($details as $itemId => $capaian) {
            $item = $items->firstWhere('id', $itemId);
            if ($item && is_numeric($capaian)) {
                $capaianValue = (int) $capaian;
                $category     = $item->master;

                // Rumus Skor Akhir per Item: (Bobot Kategori / 100) * Capaian
                $skorAkhirItem = ($category->bobot / 100) * $capaianValue;
                $set("skor_akhir_item_{$itemId}", number_format($skorAkhirItem, 2));

                $capaianPerCategory[$category->id][] = $capaianValue;
            }
        }

        $grandTotalScore = 0;

        // 2. Lakukan kalkulasi per kategori
        foreach ($items->groupBy('master.id') as $categoryId => $categoryItems) {
            $category      = $categoryItems->first()->master;
            $capaianValues = $capaianPerCategory[$categoryId] ?? [];

            if (count($capaianValues) > 0) {
                // Rumus Rata-rata Capaian: Total Capaian / Jumlah Item
                $rataRata = array_sum($capaianValues) / count($capaianValues);
                $set("rata_capaian_cat_{$categoryId}", number_format($rataRata, 2));

                // Rumus Jumlah Nilai: (Rata-rata Capaian / 100) * Bobot Kategori
                $jumlahNilai = ($rataRata / 100) * $category->bobot;
                $set("jumlah_bobot_cat_{$categoryId}", number_format($jumlahNilai, 2));

                // Tambahkan ke total skor akhir
                $grandTotalScore += $jumlahNilai;
            } else {
                $set("rata_capaian_cat_{$categoryId}", 0);
                $set("jumlah_bobot_cat_{$categoryId}", 0);
            }
        }

        // 3. Set total skor akhir
        $set('total_skor_akhir', number_format($grandTotalScore, 2));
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
