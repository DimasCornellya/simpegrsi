<?php
namespace App\Filament\Pages;

use App\Models\DetailSlipHonor;
use App\Models\HonorBulanan;
use App\Models\PotonganHonorPegawai;
use App\Models\RiwayatPotonganHonor;
use App\Models\SlipHonor;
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
use App\Exports\HonorDraftExport; 
use BezhanSalleh\FilamentShield\Traits\HasPageShield;

class ProsesFinalisasiHonor extends Page implements HasForms {
    use InteractsWithForms, HasPageShield;
    protected static ?string $navigationIcon  = 'heroicon-o-document-check';
    protected static ?string $navigationLabel = 'Proses Honor';
    protected static ?string $navigationGroup = 'Honor';
    protected static string $view             = 'filament.pages.proses-finalisasi-honor';

    public ?string $bulan       = null, $tahun       = null;
    public array $data_pegawai  = [];
    public bool $draftGenerated = false;

    public function getTitle(): string {return 'Proses & Finalisasi Honor';}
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

    public function generateDraf()
    {
        $this->validate();
        $this->draftGenerated = true;
        $this->data_pegawai = [];

        $groupedHonors = HonorBulanan::whereYear('periode', $this->tahun)
            ->whereMonth('periode', $this->bulan)
            ->where('status', 'Draft')
            ->with('pegawai', 'jenisHonor') 
            ->get()
            ->groupBy('no_induk');

        $pegawaiData = [];
        foreach ($groupedHonors as $no_induk => $honors) {
            $pegawai = $honors->first()->pegawai;
            $totalBruto = $honors->sum('jumlah_honor_bruto');
            
            $potonganPegawai = PotonganHonorPegawai::with('jenisPotonganHonor')->where('no_induk', $no_induk)->get();
            $totalPotongan = $potonganPegawai->sum('jumlah_potongan_honor');
            
            $detailPotongan = $potonganPegawai->map(fn($p) => ['nama' => $p->jenisPotonganHonor->nama_jenis_potongan_honor, 'jumlah' => $p->jumlah_potongan_honor])->toArray();
            $detailHonorDiterima = $honors->map(fn($h) => ['nama_jenis_honor' => $h->jenisHonor->nama_jenis_honor, 'jumlah_bruto' => $h->jumlah_honor_bruto])->toArray();

            $pegawaiData[] = [
                'no_induk' => $no_induk,
                'nama_pegawai' => $pegawai->nama_lengkap,
                'bruto' => $totalBruto,
                'total_potongan' => $totalPotongan,
                'netto' => $totalBruto - $totalPotongan,
                'detail_potongan' => $detailPotongan,
                'detail_honor_diterima' => $detailHonorDiterima,
            ];
        }

        usort($pegawaiData, function ($a, $b) {
            return strcmp($a['nama_pegawai'], $b['nama_pegawai']);
        });

        $this->data_pegawai = $pegawaiData;
    }

    public function updatedDataPegawai($value, $key) {
        $parts = explode('.', $key);
        $index = $parts[0];

        $bruto    = (int) str_replace('.', '', $this->data_pegawai[$index]['bruto'] ?? 0);
        $potongan = (int) str_replace('.', '', $this->data_pegawai[$index]['total_potongan'] ?? 0);

        $this->data_pegawai[$index]['netto'] = $bruto - $potongan;
    }

    protected function getHeaderActions(): array {
        return [
            Action::make('export')
                ->label('Ekspor ke Excel')
                ->icon('heroicon-o-document-arrow-down')
                ->color('success')
                ->visible(fn() => ! empty($this->data_pegawai))
                ->action(function () {
                    return Excel::download(
                        new HonorDraftExport($this->data_pegawai),
                        'Draf Honor - ' . $this->getSelectedPeriodAsString() . '.xlsx'
                    );
                }),
            Action::make('clear')->label('Bersihkan Draf')->icon('heroicon-o-arrow-path')->color('gray')->requiresConfirmation()->action('clearDraft')->visible(fn() => ! empty($this->data_pegawai)),
            Action::make('finalize')->label('Finalisasi Semua Honor')->requiresConfirmation()->action('finalizeHonor')->color('primary')->visible(fn() => ! empty($this->data_pegawai)),
        ];
    }

    public function clearDraft() {
        $this->data_pegawai   = [];
        $this->draftGenerated = false;
        Notification::make()->title('Draf telah dibersihkan.')->info()->send();
    }

    public function finalizeHonor() {
        DB::beginTransaction();
        try {
            $periode = Carbon::create($this->tahun, $this->bulan, 1)->format('Y-m-d');
            foreach ($this->data_pegawai as $data) {
                $brutoClean    = (int) str_replace('.', '', $data['bruto']);
                $potonganClean = (int) str_replace('.', '', $data['total_potongan']);
                $nettoClean    = (int) str_replace('.', '', $data['netto']);

                $slip = SlipHonor::create([
                    'no_induk'             => $data['no_induk'],
                    'periode'              => $periode,
                    'total_honor_bruto'    => $brutoClean,
                    'total_potongan_honor' => $potonganClean,
                    'total_honor_netto'    => $nettoClean,
                ]);

                foreach ($data['detail_honor_diterima'] as $detail) {
                    DetailSlipHonor::create(['id_slip_honor' => $slip->id_slip_honor, 'nama_jenis_honor' => $detail['nama_jenis_honor'], 'jumlah_bruto' => $detail['jumlah_bruto']]);
                }
                foreach ($data['detail_potongan'] as $potongan) {
                    RiwayatPotonganHonor::create(['id_slip_honor' => $slip->id_slip_honor, 'nama_potongan' => $potongan['nama'], 'jumlah_potongan' => $potongan['jumlah']]);
                }

                HonorBulanan::where('no_induk', $data['no_induk'])
                    ->whereYear('periode', $this->tahun)
                    ->whereMonth('periode', $this->bulan)
                    ->update(['status' => 'Final']);
            }
            DB::commit();
            Notification::make()->title('Honor berhasil difinalisasi!')->success()->send();
            $this->clearDraft();
        } catch (\Exception $e) {
            DB::rollBack();
            Notification::make()->title('Error')->body($e->getMessage())->danger()->send();
        }
    }
}