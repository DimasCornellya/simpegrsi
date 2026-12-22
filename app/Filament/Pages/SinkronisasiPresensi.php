<?php
namespace App\Filament\Pages;

use App\Models\PotonganKeterlambatan;
use App\Services\PresensiService;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class SinkronisasiPresensi extends Page {
    use HasPageShield;

    protected static ?string $navigationIcon  = 'heroicon-o-arrow-path-rounded-square';
    protected static ?string $navigationGroup = 'Gaji';
    protected static ?string $navigationLabel = 'Sinkronisasi Presensi';
    protected static string $view             = 'filament.pages.sinkronisasi-presensi';

    public array $data_presensi     = [];
    public bool $dataFetched        = false;
    public ?string $selectedPeriode = null;

    protected function getHeaderActions(): array {
        return [
            Action::make('preview')
                ->label('Tampilkan Pratinjau')
                ->icon('heroicon-o-magnifying-glass')
                ->form([
                    DatePicker::make('periode')
                        ->label('Pilih Periode Presensi')
                        ->native(false)
                        ->displayFormat('F Y')
                        ->required()
                        ->default(now()->format('Y-m')),
                ])
                ->action(function (array $data, PresensiService $presensiService) {
                    $periodePilihan = Carbon::parse($data['periode']);
                    $startDate      = $periodePilihan->copy()->startOfMonth();
                    $endDate        = $periodePilihan->copy()->endOfMonth();

                    $response = $presensiService->getResumeRekapitulasi($startDate, $endDate);

                    if ($response->successful()) {
                        $apiData = $response->json()['data'] ?? [];

                        $this->data_presensi = collect($apiData)
                            ->where('nominal_potongan', '>', 0)
                            ->map(function ($item) {
                                $item['nominal_potongan'] = round($item['nominal_potongan']);
                                return $item;
                            })
                            ->values()
                            ->all();

                        $this->dataFetched     = true;
                        $this->selectedPeriode = $startDate->format('Y-m-d');

                        if (empty($this->data_presensi)) {
                            Notification::make()->title("Tidak Ada Keterlambatan")->body("Tidak ada data karyawan yang terlambat untuk periode ini.")->info()->send();
                        } else {
                            Notification::make()->title("Pratinjau Ditampilkan")->body("Menampilkan " . count($this->data_presensi) . " karyawan yang terlambat.")->success()->send();
                        }
                    } else {
                        $this->data_presensi = [];
                        $this->dataFetched   = false;
                        Notification::make()
                            ->title('Gagal Mengambil Data dari API')
                            ->body("Status: {$response->status()}. Pesan: " . ($response->json('message') ?? 'Tidak ada pesan error.'))
                            ->danger()
                            ->send();
                    }
                }),

            Action::make('save')
                ->label('Simpan Potongan Keterlambatan')
                ->icon('heroicon-o-document-plus')
                ->color('primary')
                ->action('simpanSinkronisasi')
                ->requiresConfirmation()
                ->visible($this->dataFetched && ! empty($this->data_presensi)),
        ];
    }

    public function simpanSinkronisasi() {
        if (empty($this->data_presensi) || is_null($this->selectedPeriode)) {
            Notification::make()->title('Tidak Ada Data untuk Disimpan')->warning()->send();
            return;
        }

        $recordCount = 0;
        foreach ($this->data_presensi as $item) {
            if (isset($item['no_induk']) && $item['nominal_potongan'] >= 0) {
                PotonganKeterlambatan::updateOrCreate(
                    ['no_induk' => $item['no_induk'], 'periode' => $this->selectedPeriode],
                    ['nominal_potongan' => $item['nominal_potongan']]
                );
                $recordCount++;
            }
        }

        if ($recordCount > 0) {
            Notification::make()->title("Sinkronisasi Berhasil!")->body("{$recordCount} data potongan keterlambatan berhasil disimpan/diperbarui.")->success()->send();
        } else {
            Notification::make()->title("Tidak Ada Perubahan")->body("Tidak ada data baru untuk disimpan.")->info()->send();
        }

        $this->data_presensi   = [];
        $this->dataFetched     = false;
        $this->selectedPeriode = null;
    }
}