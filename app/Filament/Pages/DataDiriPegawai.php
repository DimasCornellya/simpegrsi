<?php

namespace App\Filament\Pages;

use App\Models\Pegawai;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;

class DataDiriPegawai extends Page
{
    use HasPageShield;

    protected static ?string $navigationIcon = 'heroicon-o-user-circle';
    protected static string $view = 'filament.pages.data-diri-pegawai';
    protected static ?string $navigationGroup = 'Data Pegawai';
    protected static ?string $navigationLabel = 'Data Diri';
    protected static ?string $title = 'Data Diri Pegawai';
    protected static ?string $slug = 'data-diri';
    protected static ?int $navigationSort = 2;

    public ?array $data = [];
    public ?Pegawai $pegawai = null;

    public function mount(): void
    {
        $user = Auth::user();
        if (!$user || !$user->no_induk) {
            abort(403, 'Anda tidak memiliki akses atau data pegawai tidak terhubung.');
        }

        // Eager loading tetap sama
        $this->pegawai = Pegawai::with([
            'agama_pdf',
            'profesi_pdf', 'jabatan_pdf', 'status_pegawai_pdf', 'jenjang_pendidikan_pdf', 'ruangan_pdf',
            'province_pdf', 'regency_pdf', 'district_pdf', 'village_pdf',
            'riwayat_pendidikan', 'riwayat_diklat', 'riwayat_pernikahan', 'riwayat_anak',
            'berkas.kategori_berkas', 
            'SK_Kenaikan',
        ])->where('no_induk', $user->no_induk)->first();

        if (!$this->pegawai) {
            session()->flash('error', 'Data pegawai tidak ditemukan.');
            redirect()->route('filament.admin.pages.dashboard')->send();
            return;
        }

        $this->form->fill($this->pegawai->toArray());
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('export-pdf')
                ->label('Export PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->url(fn () => route('pegawai.export.pdf', $this->pegawai->getKey()))
                ->openUrlInNewTab(),
        ];
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Tabs::make('Data Pegawai')->tabs([
                    Tabs\Tab::make('Data Pribadi & Kepegawaian')
                        ->schema([
                            Section::make('Foto Karyawan')->schema([ FileUpload::make('pasfoto')->label('')->avatar()->image()->disabled()->directory('foto_karyawan')->alignCenter(), ])->collapsible(),
                            Section::make('Data Pribadi')->schema([ TextInput::make('no_induk')->label('Nomor Induk Pegawai')->disabled(), TextInput::make('nik')->label('NIK')->disabled(), TextInput::make('nama_lengkap')->label('Nama Lengkap & Gelar')->disabled(), TextInput::make('kab_lahir')->label('Kabupaten Lahir')->disabled(), DatePicker::make('tgl_lahir')->label('Tanggal Lahir')->displayFormat('d F Y')->disabled(), TextInput::make('jk')->label('Jenis Kelamin')->formatStateUsing(fn ($state) => $state === 'L' ? 'Laki-laki' : 'Perempuan')->disabled(), TextInput::make('agama_pdf.nama_agama')->label('Agama')->disabled(), TextInput::make('status_pernikahan')->label('Status Pernikahan')->formatStateUsing(fn ($state) => match ($state) { 'M' => 'Menikah', 'BM' => 'Belum Menikah', 'JD' => 'Janda/Duda', default => $state, })->disabled(), TextInput::make('npwp')->label('NPWP')->disabled(), ])->columns(2)->collapsible(),
                            Section::make('Alamat & Kontak')->schema([ Textarea::make('alamat')->label('Alamat')->disabled(), TextInput::make('village_pdf.name')->label('Desa/Kelurahan')->disabled(), TextInput::make('district_pdf.name')->label('Kecamatan')->disabled(), TextInput::make('regency_pdf.name')->label('Kabupaten/Kota')->disabled(), TextInput::make('province_pdf.name')->label('Provinsi')->disabled(), TextInput::make('kode_pos')->label('Kode Pos')->disabled(), TextInput::make('telepon')->label('Telepon')->disabled(), TextInput::make('email')->label('Email')->disabled(), ])->columns(2)->collapsible(),
                            Section::make('Data Kepegawaian & Pendidikan')->schema([ TextInput::make('profesi_pdf.nama_profesi')->label('Profesi')->disabled(), TextInput::make('jabatan_pdf.nama_jabatan')->label('Jabatan')->disabled(), TextInput::make('status_pegawai_pdf.nama_status_pegawai')->label('Status Pegawai')->disabled(), TextInput::make('ruangan_pdf.nama_ruangan')->label('Ruangan')->disabled(), DatePicker::make('tmt')->label('TMT')->displayFormat('d F Y')->disabled(), DatePicker::make('tgl_kenaikan')->label('Tanggal Kenaikan Terakhir')->displayFormat('d F Y')->disabled(), TextInput::make('jenjang_pendidikan_pdf.nama_jenjang_pendidikan')->label('Jenjang Pendidikan')->disabled(), TextInput::make('pend_terakhir')->label('Pendidikan Terakhir')->disabled(), ])->columns(2)->collapsible(),
                        ]),
                    
                    Tabs\Tab::make('Riwayat Pendidikan')->badge(count($this->pegawai?->riwayat_pendidikan ?? []))->schema([ Repeater::make('riwayat_pendidikan')->relationship()->schema([ TextInput::make('jenjang')->disabled(), TextInput::make('jurusan')->disabled(), TextInput::make('lembaga')->label('Lembaga Pendidikan')->disabled(), TextInput::make('tahun_lulus')->disabled(), ])->columns(4)->disabled()->label(''), ]),
                    Tabs\Tab::make('Riwayat Diklat')->badge(count($this->pegawai?->riwayat_diklat ?? []))->schema([ Repeater::make('riwayat_diklat')->relationship()->schema([ TextInput::make('nama_diklat')->disabled(), TextInput::make('penyelenggara')->disabled(), TextInput::make('tahun_diklat')->disabled(), ])->columns(3)->disabled()->label(''), ]),
                    Tabs\Tab::make('Riwayat Pernikahan')->badge(count($this->pegawai?->riwayat_pernikahan ?? []))->schema([ Repeater::make('riwayat_pernikahan')->relationship()->schema([ TextInput::make('nama_lengkap')->disabled(), TextInput::make('pekerjaan')->disabled(), DatePicker::make('tgl_menikah')->displayFormat('d F Y')->disabled(), ])->columns(3)->disabled()->label(''), ]),
                    Tabs\Tab::make('Riwayat Anak')->badge(count($this->pegawai?->riwayat_anak ?? []))->schema([ Repeater::make('riwayat_anak')->relationship()->schema([ TextInput::make('nama_anak')->disabled(), TextInput::make('jk_anak')->label('Jenis Kelamin')->formatStateUsing(fn ($state) => $state === 'L' ? 'Laki-laki' : 'Perempuan')->disabled(), DatePicker::make('tgl_lahir')->displayFormat('d F Y')->disabled(), TextInput::make('status')->disabled(), ])->columns(4)->disabled()->label(''), ]),

                    // --== TAB BARU UNTUK BERKAS (MENGGUNAKAN PLACEHOLDER) ==--
                    Tabs\Tab::make('Berkas Pegawai')
                        ->badge(count($this->pegawai?->berkas ?? []))
                        ->schema([
                            Placeholder::make('berkas_pegawai_table')
                                ->label('')
                                ->content(function ($get) {
                                    $berkasItems = $this->pegawai->berkas;
                                    if ($berkasItems->isEmpty()) {
                                        return new \Illuminate\Support\HtmlString('<div class="text-center text-gray-500 dark:text-gray-400 py-4">Tidak ada data berkas.</div>');
                                    }

                                    // Membuat SVG untuk ikon unduh
                                    $downloadIcon = '<svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>';

                                    $table = '<div class="fi-section rounded-xl bg-white shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10"><div class="overflow-x-auto"><table class="w-full text-sm text-left text-gray-500 dark:text-gray-400"><thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"><tr><th scope="col" class="px-6 py-3">Nama Berkas</th><th scope="col" class="px-6 py-3">Kategori</th><th scope="col" class="px-6 py-3">Masa Berlaku</th><th scope="col" class="px-6 py-3 text-center">Aksi</th></tr></thead><tbody>';
                                    foreach ($berkasItems as $item) {
                                        $tgl = $item->expired_at ? Carbon::parse($item->expired_at)->isoFormat('DD MMMM YYYY') : '-';
                                        $url = Storage::url($item->file);
                                        $table .= '<tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600"><td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">' . e($item->nama_berkas) . '</td><td class="px-6 py-4">' . e($item->kategori_berkas->nama_kategori_berkas ?? '-') . '</td><td class="px-6 py-4">' . $tgl . '</td><td class="px-6 py-4 text-center"><a href="' . $url . '" target="_blank" class="inline-flex items-center justify-center fi-btn-label gap-1 font-medium text-primary-600 hover:underline dark:text-primary-500">' . $downloadIcon . ' Unduh</a></td></tr>';
                                    }
                                    $table .= '</tbody></table></div></div>';
                                    
                                    return new \Illuminate\Support\HtmlString($table);
                                }),
                        ]),

                    // --== TAB BARU UNTUK SK KENAIKAN (MENGGUNAKAN PLACEHOLDER) ==--
                    Tabs\Tab::make('SK Kenaikan')
                        ->badge(count($this->pegawai?->SK_Kenaikan ?? []))
                        ->schema([
                            Placeholder::make('sk_kenaikan_table')
                                ->label('')
                                ->content(function ($get) {
                                    $skItems = $this->pegawai->SK_Kenaikan;
                                    if ($skItems->isEmpty()) {
                                        return new \Illuminate\Support\HtmlString('<div class="text-center text-gray-500 dark:text-gray-400 py-4">Tidak ada data SK Kenaikan.</div>');
                                    }
                                    
                                    $downloadIcon = '<svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>';

                                    $table = '<div class="fi-section rounded-xl bg-white shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10"><div class="overflow-x-auto"><table class="w-full text-sm text-left text-gray-500 dark:text-gray-400"><thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"><tr><th scope="col" class="px-6 py-3">Nama SK</th><th scope="col" class="px-6 py-3">Tgl. Kenaikan Berikutnya</th><th scope="col" class="px-6 py-3 text-center">Aksi</th></tr></thead><tbody>';
                                    foreach ($skItems as $item) {
                                        $tgl = $item->tgl_kenaikan_berikutnya ? Carbon::parse($item->tgl_kenaikan_berikutnya)->isoFormat('DD MMMM YYYY') : '-';
                                        $url = Storage::url($item->file);
                                        $table .= '<tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600"><td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">' . e($item->nama_berkas) . '</td><td class="px-6 py-4">' . $tgl . '</td><td class="px-6 py-4 text-center"><a href="' . $url . '" target="_blank" class="inline-flex items-center justify-center fi-btn-label gap-1 font-medium text-primary-600 hover:underline dark:text-primary-500">' . $downloadIcon . ' Unduh</a></td></tr>';
                                    }
                                    $table .= '</tbody></table></div></div>';
                                    
                                    return new \Illuminate\Support\HtmlString($table);
                                }),
                        ]),
                ]),
            ])
            ->statePath('data')
            ->model($this->pegawai);
    }
}