<?php
namespace App\Filament\Pages;

use App\Exports\GajiDraftExport;
use App\Models\DetailGajiPotongan;
use App\Models\GajiBulanan;
use App\Models\Pegawai;
use App\Models\PotonganKeterlambatan;
use App\Models\PotonganPegawai;
use App\Models\Pph21Bulanan;
use App\Models\RiwayatTunjanganGaji;
use App\Models\SlipHonor;
use App\Models\TunjanganPegawai;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Enums\MaxWidth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ProsesGajiBulanan extends Page implements HasForms {
    use InteractsWithForms, HasPageShield;

    public ?string $bulan       = null, $tahun       = null;
    public array $data_pegawai  = [];
    public bool $draftGenerated = false;

    protected static ?string $navigationIcon  = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationGroup = 'Gaji';
    protected static ?string $navigationLabel = 'Proses Gaji Bulanan';
    protected static string $view             = 'filament.pages.proses-gaji-bulanan';

    public function getTitle(): string {return 'Proses Gaji Bulanan';}
    public function getMaxContentWidth(): MaxWidth {return MaxWidth::Full;}
    public function mount(): void {$this->form->fill(['bulan' => date('n'), 'tahun' => date('Y')]);}

    protected function getFormSchema(): array {
        return [
            Grid::make(2)->schema([
                Select::make('bulan')->label('Bulan')->options([1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'])->required(),
                TextInput::make('tahun')->label('Tahun')->numeric()->required()->minLength(4)->maxLength(4),
            ]),
        ];
    }

    public function getSelectedPeriodAsString(): string {
        if (! $this->bulan || ! $this->tahun) {
            return '';
        }
        return Carbon::create(month: $this->bulan, year: $this->tahun)->translatedFormat('F Y');
    }

    public function generateDraf() {
        $this->validate();
        $this->draftGenerated = true;
        $this->data_pegawai   = [];

        $periodeGaji     = Carbon::create($this->tahun, $this->bulan, 1);
        $periodePresensi = $periodeGaji->copy()->subMonth();

        $pegawais = Pegawai::query()
            ->whereHas('statusPegawai', function ($query) {
                $query->where('nama_status_pegawai', '!=', 'Pensiun')->where('nama_status_pegawai', '!=', 'Meninggal');
            })
            ->whereHas('gajiPokok')
            ->orderBy('nama_lengkap', 'asc')
            ->get();

        foreach ($pegawais as $pegawai) {
            // --- PENDAPATAN ---
            $gaji_pokok       = $pegawai->gajiPokok->gaji_pokok ?? 0;
            $tunjangans       = TunjanganPegawai::with('tunjangan')->where('no_induk', $pegawai->no_induk)->get();
            $total_tunjangan  = $tunjangans->sum('nominal_tunjangan');
            $detail_tunjangan = $tunjangans->map(fn($t) => ['nama' => $t->tunjangan->nama_tunjangan, 'jumlah' => $t->nominal_tunjangan])->toArray();

            $total_honor_netto = SlipHonor::where('no_induk', $pegawai->no_induk)->whereYear('periode', $this->tahun)->whereMonth('periode', $this->bulan)->sum('total_honor_netto');

            $total_pendapatan = $gaji_pokok + $total_tunjangan + $total_honor_netto;

            // --- POTONGAN ---
            $detail_potongan      = [];
            $potongan_tetap       = PotonganPegawai::with('potongan')->where('no_induk', $pegawai->no_induk)->get();
            $total_potongan_tetap = $potongan_tetap->sum('jumlah');
            foreach ($potongan_tetap as $p) {
                $detail_potongan[] = ['nama' => $p->potongan->nama_potongan, 'jumlah' => $p->jumlah];
            }
            $potongan_pph21 = Pph21Bulanan::where('no_induk', $pegawai->no_induk)->whereYear('periode', $this->tahun)->whereMonth('periode', $this->bulan)->value('jumlah_pph21') ?? 0;
            if ($potongan_pph21 > 0) {
                $detail_potongan[] = ['nama' => 'PPh Pasal 21', 'jumlah' => $potongan_pph21];
            }
            $potongan_keterlambatan = PotonganKeterlambatan::where('no_induk', $pegawai->no_induk)->whereYear('periode', $periodePresensi->year)->whereMonth('periode', $periodePresensi->month)->value('nominal_potongan') ?? 0;
            if ($potongan_keterlambatan > 0) {
                $detail_potongan[] = ['nama' => 'Potongan Keterlambatan', 'jumlah' => $potongan_keterlambatan];
            }
            $total_potongan = $total_potongan_tetap + $potongan_pph21 + $potongan_keterlambatan;

            // --- KALKULASI AKHIR ---
            $sisa_gaji = $total_pendapatan - $total_potongan;

            $this->data_pegawai[] = [
                'no_induk'         => $pegawai->no_induk,
                'nama_pegawai'     => $pegawai->nama_lengkap,
                'gaji_pokok'       => $gaji_pokok,
                'total_tunjangan'  => $total_tunjangan,
                'total_honor'      => $total_honor_netto,
                'total_pendapatan' => $total_pendapatan,
                'total_potongan'   => $total_potongan,
                'sisa_gaji'        => $sisa_gaji,
                'detail_tunjangan' => $detail_tunjangan,
                'detail_potongan'  => $detail_potongan,
            ];
        }
    }

    public function updatedDataPegawai($value, $key) {
        $parts                                   = explode('.', $key);
        $index                                   = $parts[0];
        $pendapatan                              = (int) str_replace('.', '', $this->data_pegawai[$index]['total_pendapatan'] ?? 0);
        $potongan                                = (int) str_replace('.', '', $this->data_pegawai[$index]['total_potongan'] ?? 0);
        $this->data_pegawai[$index]['sisa_gaji'] = $pendapatan - $potongan;
    }

    public function saveGaji() {
        $periodeToSave = Carbon::create($this->tahun, $this->bulan, 1)->format('Y-m-d');
        DB::beginTransaction();
        try {
            foreach ($this->data_pegawai as $gaji) {
                $gaji_pokok_clean       = (int) str_replace('.', '', $gaji['gaji_pokok']);
                $total_tunjangan_clean  = (int) str_replace('.', '', $gaji['total_tunjangan']);
                $total_honor_clean      = (int) str_replace('.', '', $gaji['total_honor']);
                $total_pendapatan_clean = (int) str_replace('.', '', $gaji['total_pendapatan']);
                $total_potongan_clean   = (int) str_replace('.', '', $gaji['total_potongan']);
                $sisa_gaji_clean        = (int) str_replace('.', '', $gaji['sisa_gaji']);

                $gajiBulanan = GajiBulanan::updateOrCreate(
                    ['no_induk' => $gaji['no_induk'], 'periode' => $periodeToSave],
                    [
                        'gaji_pokok'       => $gaji_pokok_clean,
                        'total_tunjangan'  => $total_tunjangan_clean,
                        'total_honor'      => $total_honor_clean,
                        'total_pendapatan' => $total_pendapatan_clean,
                        'total_potongan'   => $total_potongan_clean,
                        'sisa_gaji'        => $sisa_gaji_clean,
                    ]
                );

                RiwayatTunjanganGaji::where('id_gaji_bulanan', $gajiBulanan->id_gaji_bulanan)->delete();
                if (! empty($gaji['detail_tunjangan'])) {
                    foreach ($gaji['detail_tunjangan'] as $tunjangan) {
                        RiwayatTunjanganGaji::create([
                            'id_gaji_bulanan'  => $gajiBulanan->id_gaji_bulanan,
                            'nama_tunjangan'   => $tunjangan['nama'],
                            'jumlah_tunjangan' => $tunjangan['jumlah'],
                        ]);
                    }
                }

                DetailGajiPotongan::where('id_gaji_bulanan', $gajiBulanan->id_gaji_bulanan)->delete();
                if (! empty($gaji['detail_potongan'])) {
                    foreach ($gaji['detail_potongan'] as $potongan) {
                        DetailGajiPotongan::create([
                            'id_gaji_bulanan' => $gajiBulanan->id_gaji_bulanan,
                            'nama_potongan'   => $potongan['nama'],
                            'jumlah_potongan' => $potongan['jumlah'],
                        ]);
                    }
                }
            }
            DB::commit();
            Notification::make()->title('Data gaji berhasil disimpan')->success()->send();
            $this->clearDraft();
        } catch (\Exception $e) {
            DB::rollBack();
            Notification::make()->title('Terjadi kesalahan')->body($e->getMessage())->danger()->send();
        }
    }

    protected function getHeaderActions(): array {
        return [
            Action::make('export')->label('Ekspor ke Excel')->icon('heroicon-o-document-arrow-down')->color('success')->visible(fn() => ! empty($this->data_pegawai))
                ->action(fn() => Excel::download(new GajiDraftExport($this->data_pegawai), 'Draf Gaji - ' . $this->getSelectedPeriodAsString() . '.xlsx')),
            Action::make('clear')->label('Bersihkan Draf')->icon('heroicon-o-arrow-path')->color('gray')->requiresConfirmation()->action('clearDraft')->visible(fn() => ! empty($this->data_pegawai)),
            Action::make('save')->label('Simpan Semua Gaji')->icon('heroicon-o-document-check')->action('saveGaji')->color('primary')->visible(fn() => ! empty($this->data_pegawai)),
        ];
    }

    public function clearDraft() {
        $this->data_pegawai   = [];
        $this->draftGenerated = false;
        Notification::make()->title('Draf telah dibersihkan.')->info()->send();
    }
}