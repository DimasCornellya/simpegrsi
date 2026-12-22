<?php
namespace App\Filament\Pages;

use App\Models\InsentifBulanan;
use App\Models\PotonganInsentifPegawai;
use App\Models\RiwayatPotonganInsentif;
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
use App\Exports\InsentifDraftExport;

class ProsesFinalisasiInsentif extends Page implements HasForms {
    use InteractsWithForms, HasPageShield;

    protected static ?string $navigationIcon  = 'heroicon-o-fire';
    protected static ?string $navigationLabel = 'Proses Insentif';
    protected static ?string $navigationGroup = 'Insentif';
    protected static string $view             = 'filament.pages.proses-finalisasi-insentif';

    public ?string $bulan       = null;
    public ?string $tahun       = null;
    public array $data_insentif = [];
    public bool $draftGenerated = false;

    public function getTitle(): string {
        return 'Proses & Finalisasi Insentif';
    }

    public function getMaxContentWidth(): MaxWidth {
        return MaxWidth::Full;
    }

    public function mount(): void {
        $this->form->fill(['bulan' => date('n'), 'tahun' => date('Y')]);
    }

    protected function getFormSchema(): array {
        return [
            Grid::make(2)->schema([
                Select::make('bulan')->label('Bulan')->options([
                    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4      => 'April', 5    => 'Mei', 6       => 'Juni',
                    7 => 'Juli', 8    => 'Agustus', 9  => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
                ])->required(),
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
        $this->data_insentif = [];

        $insentifDrafts = InsentifBulanan::with('pegawai')
            ->whereYear('periode', $this->tahun)
            ->whereMonth('periode', $this->bulan)
            ->where('status', 'Draft')
            ->join('pegawai', 'insentif_bulanan.no_induk', '=', 'pegawai.no_induk')
            ->orderBy('pegawai.nama_lengkap', 'asc')
            ->select('insentif_bulanan.*')
            ->get();

        foreach ($insentifDrafts as $insentif) {
            $detailPotongan = [];
            
            $potonganTetap = PotonganInsentifPegawai::with('potonganInsentif')->where('no_induk', $insentif->no_induk)->get();
            $totalPotonganTetap = $potonganTetap->sum('jumlah_potongan_insentif');
            foreach ($potonganTetap as $p) {
                $detailPotongan[] = ['nama' => $p->potonganInsentif->nama_potongan_insentif, 'jumlah' => $p->jumlah_potongan_insentif];
            }

            $potonganPPh21 = $insentif->potongan_pph21 ?? 0;
            if ($potonganPPh21 > 0) {
                $detailPotongan[] = ['nama' => 'PPh Pasal 21', 'jumlah' => $potonganPPh21];
            }
            
            $totalPotongan = $totalPotonganTetap + $potonganPPh21;

            $bruto = $insentif->jumlah_insentif_bruto;
            $netto = $bruto - $totalPotongan;

            $this->data_insentif[] = [
                'id' => $insentif->id,
                'no_induk' => $insentif->no_induk,
                'nama_pegawai' => $insentif->pegawai->nama_lengkap,
                'bruto' => $bruto,
                'total_potongan' => $totalPotongan,
                'netto' => $netto,
                'detail_potongan' => $detailPotongan,
            ];
        }
    }

    public function updatedDataInsentif($value, $key) {
        $cleanedValue = (int) str_replace('.', '', $value);
        $parts        = explode('.', $key);
        $index        = $parts[0];
        $field        = $parts[1];

        $this->data_insentif[$index][$field] = $cleanedValue;

        $bruto    = (int) ($this->data_insentif[$index]['bruto'] ?? 0);
        $potongan = (int) ($this->data_insentif[$index]['total_potongan'] ?? 0);

        $this->data_insentif[$index]['netto'] = $bruto - $potongan;
    }

    protected function getHeaderActions(): array {
        return [
             Action::make('export')
                ->label('Ekspor ke Excel')
                ->icon('heroicon-o-document-arrow-down')
                ->color('success')
                ->visible(fn() => ! empty($this->data_insentif))
                ->action(function () {
                    return Excel::download(
                        new InsentifDraftExport($this->data_insentif),
                        'Draf Insentif - ' . $this->getSelectedPeriodAsString() . '.xlsx'
                    );
                }),

            Action::make('clear')
                ->label('Bersihkan Draf')
                ->icon('heroicon-o-arrow-path')
                ->color('gray')
                ->requiresConfirmation()
                ->action('clearDraft')
                ->visible(fn() => ! empty($this->data_insentif)),

            Action::make('finalize')->label('Finalisasi Semua Insentif')
                ->requiresConfirmation()->action('finalizeInsentif')
                ->color('primary')->visible(fn() => ! empty($this->data_insentif)),
        ];
    }

    public function clearDraft() {
        $this->data_insentif  = [];
        $this->draftGenerated = false;
        Notification::make()->title('Draf telah dibersihkan.')->info()->send();
    }

    public function finalizeInsentif() {
        DB::beginTransaction();
        try {
            foreach ($this->data_insentif as $data) {
                $insentif = InsentifBulanan::find($data['id']);
                $insentif->update([
                    'jumlah_insentif_bruto'   => (int) str_replace('.', '', $data['bruto']),
                    'total_potongan_insentif' => (int) str_replace('.', '', $data['total_potongan']),
                    'jumlah_insentif_netto'   => (int) str_replace('.', '', $data['netto']),
                    'status'                  => 'Final',
                ]);

                if ($insentif->wasChanged()) {
                    RiwayatPotonganInsentif::where('insentif_bulanan_id', $insentif->id)->delete();
                    foreach ($data['detail_potongan'] as $potongan) {
                        RiwayatPotonganInsentif::create([
                            'insentif_bulanan_id' => $insentif->id,
                            'nama_potongan'       => $potongan['nama'],
                            'jumlah_potongan'     => $potongan['jumlah'],
                        ]);
                    }
                }
            }
            DB::commit();
            Notification::make()->title('Insentif berhasil difinalisasi!')->success()->send();
            $this->clearDraft();
        } catch (\Exception $e) {
            DB::rollBack();
            Notification::make()->title('Error')->body($e->getMessage())->danger()->send();
        }
    }
}