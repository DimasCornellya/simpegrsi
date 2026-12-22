<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PegawaiResource\Pages;
use App\Filament\Resources\PegawaiResource\RelationManagers;
use App\Models\Pegawai;
use BezhanSalleh\FilamentShield\Contracts\HasShieldPermissions;
use Filament\Forms;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Excel;
use pxlrbt\FilamentExcel\Actions\Tables\ExportAction as ExcelExportAction;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;
use pxlrbt\FilamentExcel\Columns\Column;
use pxlrbt\FilamentExcel\Exports\ExcelExport;

class PegawaiResource extends Resource implements HasShieldPermissions
{
    protected static ?string $model = Pegawai::class;
    protected static ?string $navigationIcon = 'heroicon-o-identification';
    protected static ?string $navigationGroup = 'Data Pegawai';
    protected static ?string $navigationLabel = 'Pegawai';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Section Data Pegawai
                Section::make('Data Pegawai')
                    ->schema([
                        Forms\Components\TextInput::make('no_induk')
                            ->label('Nomor Induk Pegawai')
                            ->required()
                            ->helperText('Mengganti NIP Sama Dengan Mengganti Seluruh Relasi Seperti Gaji Potongan dls.')
                            ->placeholder('Nomor Induk Pegawai'),

                        Forms\Components\TextInput::make('nik')
                            ->label('NIK')
                            ->numeric()
                            ->required()
                            ->length(16)
                            ->placeholder('NIK'),

                        Forms\Components\TextInput::make('nama_lengkap')
                            ->label('Nama Lengkap & Gelar')
                            ->required()
                            ->placeholder('Nama Lengkap & Gelar'),

                        Forms\Components\TextInput::make('kab_lahir')
                            ->label('Kabupaten Lahir')
                            ->required()
                            ->placeholder('Kabupaten Lahir'),

                        Forms\Components\DatePicker::make('tgl_lahir')
                            ->label('Tanggal Lahir')
                            ->native(false)
                            ->required()
                            ->displayFormat('d-m-Y')
                            ->placeholder('Tanggal Lahir'),

                        Forms\Components\Select::make('jk')
                            ->label('Jenis Kelamin')
                            ->placeholder('Pilih Jenis Kelamin')
                            ->required()
                            ->options([
                                'L' => 'Laki-laki', 
                                'P' => 'Perempuan'
                            ]),

                        Forms\Components\Select::make('agama')
                            ->label('Agama')
                            ->required()
                            ->relationship('agamaPilihan', 'nama_agama')
                            ->placeholder('Pilih Agama'),

                        Forms\Components\Select::make('status_pernikahan')
                            ->label('Status Pernikahan')
                            ->required()
                            ->placeholder('Pilih Status Pernikahan')
                            ->options([
                                'M' => 'Menikah', 
                                'BM' => 'Belum Menikah', 
                                'JD' => 'Janda/Duda'
                            ]),
                        
                        // Alamat Section
                        Forms\Components\Select::make('province')
                            ->label('Provinsi')
                            ->required()
                            ->relationship('provinceForFilament', 'name')
                            ->preload()
                            ->searchable()
                            ->placeholder('Pilih Provinsi')
                            ->reactive()
                            ->afterStateUpdated(function (callable $set) {
                                $set('regency', null);
                                $set('district', null);
                                $set('village', null);
                            }),
                            
                        Forms\Components\Select::make('regency')
                            ->label('Kabupaten/Kota')
                            ->required()
                            ->searchable()
                            ->placeholder('Pilih Kabupaten/Kota')
                            ->options(function (callable $get) {
                                $provinceId = $get('province');
                                if (!$provinceId) {
                                    return [];
                                }
                                return \App\Models\Regency::where('province_id', $provinceId)
                                    ->pluck('name', 'id');
                            })
                            ->reactive()
                            ->afterStateUpdated(function (callable $set) {
                                $set('district', null);
                                $set('village', null);
                            }),
                            
                        Forms\Components\Select::make('district')
                            ->label('Kecamatan')
                            ->required()
                            ->searchable()
                            ->placeholder('Pilih Kecamatan')
                            ->options(function (callable $get) {
                                $regencyId = $get('regency');
                                if (!$regencyId) {
                                    return [];
                                }
                                return \App\Models\District::where('regency_id', $regencyId)
                                    ->pluck('name', 'id');
                            })
                            ->reactive()
                            ->afterStateUpdated(function (callable $set) {
                                $set('village', null);
                            }),

                        Forms\Components\Select::make('village')
                            ->label('Desa/Kelurahan')
                            ->required()
                            ->searchable()
                            ->placeholder('Pilih Desa/Kelurahan')
                            ->options(function (callable $get) {
                                $districtId = $get('district');
                                if (!$districtId) {
                                    return [];
                                }
                                return \App\Models\Village::where('district_id', $districtId)
                                    ->pluck('name', 'id');
                            }),

                        Forms\Components\Textarea::make('alamat')
                            ->label('Alamat')
                            ->required()
                            ->placeholder('Alamat'),

                        Forms\Components\TextInput::make('kode_pos')
                            ->label('Kode Pos')
                            ->required()
                            ->numeric()
                            ->length(5)
                            ->placeholder('Kode Pos'),

                        Forms\Components\TextInput::make('telepon')
                            ->label('Telepon')
                            ->required()
                            ->numeric()
                            ->placeholder('Telepon'),

                        Forms\Components\TextInput::make('email')
                            ->label('Email')
                            ->required()
                            ->placeholder('Email')
                            ->email(),

                        Forms\Components\TextInput::make('npwp')
                            ->label('NPWP')
                            ->numeric()
                            ->placeholder('NPWP'),

                        Forms\Components\Select::make('id_jenjang_pendidikan')
                            ->label('Jenjang Pendidikan')
                            ->required()
                            ->relationship('jenjangPendidikan', 'nama_jenjang_pendidikan')
                            ->preload()
                            ->searchable()
                            ->placeholder('Pilih Jenjang Pendidikan'),

                        Forms\Components\TextInput::make('pend_terakhir')
                            ->label('Pendidikan Terakhir')
                            ->required()
                            ->placeholder('Pendidikan Terakhir'),
                    ])
                    ->columnSpan(4)
                    ->columns(1),

                // Section Foto dan Data Kepegawaian
                Section::make()
                    ->schema([
                        Forms\Components\FileUpload::make('pasfoto')
                            ->label('Foto Karyawan')
                            ->avatar()
                            ->imageEditor()
                            ->imageEditorAspectRatios(['1:1'])
                            ->directory('foto_karyawan'),

                        Forms\Components\DatePicker::make('tmt')
                            ->label('TMT')
                            ->placeholder('TMT')
                            ->displayFormat('d-m-Y')
                            ->native(false),
                        
                        Forms\Components\Select::make('profesi')
                            ->label('Profesi')
                            ->required()
                            ->relationship('profesiForFilament', 'nama_profesi')
                            ->preload()
                            ->searchable()
                            ->placeholder('Pilih Profesi'),

                        Forms\Components\Select::make('id_bidang')
                            ->label('Bidang')
                            ->required()
                            ->relationship('bidang', 'nama_bidang')
                            ->preload()
                            ->searchable()
                            ->placeholder('Pilih Bidang'),

                        Forms\Components\Select::make('id_jabatan')
                            ->label('Jabatan')
                            ->required()
                            ->relationship('jabatan', 'nama_jabatan')
                            ->preload()
                            ->searchable()
                            ->placeholder('Pilih Jabatan'),
                        
                        Forms\Components\Select::make('status_pegawai')
                            ->label('Status Pegawai')
                            ->required()
                            ->relationship('statusPegawaiForFilament', 'nama_status_pegawai')
                            ->preload()
                            ->searchable()
                            ->placeholder('Pilih Status Pegawai'),
                            
                        Forms\Components\Select::make('id_ruangan')
                            ->label('Ruangan')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->relationship('ruangan', 'nama_ruangan'),

                        Forms\Components\DatePicker::make('tgl_kenaikan')
                            ->label('Tanggal Kenaikan')
                            ->placeholder('Tanggal Kenaikan')
                            ->displayFormat('d-m-Y')
                            ->native(false)
                            ->helperText('Tanggal kenaikan pangkat, jika tidak ada biarkan kosong'),
                    ])
                    ->columnSpan(2)
                    ->columns(1),
            ])
            ->columns(6);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('pasfoto')
                    ->label(' ')
                    ->circular()
                    ->grow(false),

                Tables\Columns\TextColumn::make('no_induk')
                    ->label('NIP')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('nama_lengkap')
                    ->label('Nama Lengkap')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('jabatan.nama_jabatan')
                    ->label('Jabatan')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('ruangan.nama_ruangan')
                    ->label('Ruangan')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('statusPegawaiForFilament.nama_status_pegawai')
                    ->label('Status Pegawai')
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('id_ruangan')
                    ->label('Ruangan')
                    ->relationship('ruangan', 'nama_ruangan')
                    ->searchable()
                    ->placeholder('Pilih Ruangan'),

                Tables\Filters\SelectFilter::make('id_jabatan')
                    ->label('Jabatan')
                    ->relationship('jabatan', 'nama_jabatan')
                    ->placeholder('Pilih Jabatan'),
                
                Tables\Filters\SelectFilter::make('status_pegawai')
                    ->label('Status Pegawai')
                    ->relationship('statusPegawaiForFilament', 'nama_status_pegawai')
                    ->placeholder('Pilih Status Pegawai'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->headerActions([
                ExcelExportAction::make()
                    ->label('Export Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->exports([
                        ExcelExport::make('all_data')
                            ->withFilename('Data Pegawai Lengkap - ' . date('Y-m-d'))
                            ->withWriterType(Excel::XLSX)
                            ->modifyQueryUsing(function (Builder $query) {
                                return $query->with([
                                    'agamaPilihan', 
                                    'province_pdf', 
                                    'regency_pdf', 
                                    'district_pdf', 
                                    'village_pdf',
                                    'jenjangPendidikan', 
                                    'profesi_pdf', 
                                    'jabatan', 
                                    'statusPegawaiForFilament', 
                                    'ruangan',
                                ]);
                            })
                            ->withColumns([
                                Column::make('no_induk')->heading('Nomor Induk'),
                                Column::make('nik')->heading('NIK')->formatStateUsing(fn($state) => '`' . $state),
                                Column::make('nama_lengkap')->heading('Nama Lengkap'),
                                Column::make('kab_lahir')->heading('Kabupaten Lahir'),
                                Column::make('tgl_lahir')->heading('Tanggal Lahir'),
                                Column::make('jk')->heading('Jenis Kelamin')->formatStateUsing(fn($state) => $state === 'L' ? 'Laki-laki' : 'Perempuan'),
                                Column::make('agamaPilihan.nama_agama')->heading('Agama'),
                                Column::make('status_pernikahan')->heading('Status Pernikahan')->formatStateUsing(fn($state) => match ($state) {
                                    'M' => 'Menikah',
                                    'BM' => 'Belum Menikah',
                                    'JD' => 'Janda/Duda',
                                    default => ''
                                }),
                                Column::make('alamat')->heading('Alamat'),
                                Column::make('village_pdf.name')->heading('Desa/Kelurahan'),
                                Column::make('district_pdf.name')->heading('Kecamatan'),
                                Column::make('regency_pdf.name')->heading('Kabupaten/Kota'),
                                Column::make('province_pdf.name')->heading('Provinsi'),
                                Column::make('kode_pos')->heading('Kode Pos'),
                                Column::make('telepon')->heading('Telepon'),
                                Column::make('email')->heading('Email'),
                                Column::make('npwp')->heading('NPWP')->formatStateUsing(fn($state) => '`' . $state),
                                Column::make('jenjangPendidikan.nama_jenjang_pendidikan')->heading('Jenjang Pendidikan'),
                                Column::make('pend_terakhir')->heading('Pendidikan Terakhir'),
                                Column::make('tmt')->heading('TMT'),
                                Column::make('profesi_pdf.nama_profesi')->heading('Profesi'),
                                Column::make('jabatan.nama_jabatan')->heading('Jabatan'),
                                Column::make('statusPegawaiForFilament.nama_status_pegawai')->heading('Status Pegawai'),
                                Column::make('ruangan.nama_ruangan')->heading('Ruangan'),
                                Column::make('tgl_kenaikan')->heading('Tanggal Kenaikan Pangkat'),
                            ]),
                    ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    ExportBulkAction::make()
                        ->label('Export Data Terpilih')
                        ->icon('heroicon-o-arrow-down-tray')
                        ->color('success')
                        ->exports([
                            ExcelExport::make('selected')
                                ->withFilename('Data Pegawai Terpilih - ' . date('Y-m-d'))
                                ->withWriterType(Excel::XLSX)
                                ->modifyQueryUsing(function (Builder $query) {
                                    return $query->with([
                                        'agamaPilihan', 
                                        'province_pdf', 
                                        'regency_pdf', 
                                        'district_pdf', 
                                        'village_pdf',
                                        'jenjangPendidikan', 
                                        'profesi_pdf', 
                                        'jabatan', 
                                        'statusPegawaiForFilament', 
                                        'ruangan',
                                    ]);
                                })
                                ->withColumns([
                                    Column::make('no_induk')->heading('Nomor Induk'),
                                    Column::make('nik')->heading('NIK')->formatStateUsing(fn($state) => '`' . $state),
                                    Column::make('nama_lengkap')->heading('Nama Lengkap'),
                                    Column::make('kab_lahir')->heading('Kabupaten Lahir'),
                                    Column::make('tgl_lahir')->heading('Tanggal Lahir'),
                                    Column::make('jk')->heading('Jenis Kelamin')->formatStateUsing(fn($state) => $state === 'L' ? 'Laki-laki' : 'Perempuan'),
                                    Column::make('agamaPilihan.nama_agama')->heading('Agama'),
                                    Column::make('status_pernikahan')->heading('Status Pernikahan')->formatStateUsing(fn($state) => match ($state) {
                                        'M' => 'Menikah',
                                        'BM' => 'Belum Menikah',
                                        'JD' => 'Janda/Duda',
                                        default => ''
                                    }),
                                    Column::make('alamat')->heading('Alamat'),
                                    Column::make('village_pdf.name')->heading('Desa/Kelurahan'),
                                    Column::make('district_pdf.name')->heading('Kecamatan'),
                                    Column::make('regency_pdf.name')->heading('Kabupaten/Kota'),
                                    Column::make('province_pdf.name')->heading('Provinsi'),
                                    Column::make('kode_pos')->heading('Kode Pos'),
                                    Column::make('telepon')->heading('Telepon'),
                                    Column::make('email')->heading('Email'),
                                    Column::make('npwp')->heading('NPWP')->formatStateUsing(fn($state) => '`' . $state),
                                    Column::make('jenjangPendidikan.nama_jenjang_pendidikan')->heading('Jenjang Pendidikan'),
                                    Column::make('pend_terakhir')->heading('Pendidikan Terakhir'),
                                    Column::make('tmt')->heading('TMT'),
                                    Column::make('profesi_pdf.nama_profesi')->heading('Profesi'),
                                    Column::make('jabatan.nama_jabatan')->heading('Jabatan'),
                                    Column::make('statusPegawaiForFilament.nama_status_pegawai')->heading('Status Pegawai'),
                                    Column::make('ruangan.nama_ruangan')->heading('Ruangan'),
                                    Column::make('tgl_kenaikan')->heading('Tanggal Kenaikan Pangkat'),
                                ]),
                        ]),
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\BerkasRelationManager::class,
            RelationManagers\RiwayatPendidikanRelationManager::class,
            RelationManagers\RiwayatDiklatRelationManager::class,
            RelationManagers\RiwayatPernikahanRelationManager::class,
            RelationManagers\RiwayatAnakRelationManager::class,
            RelationManagers\SkkenaikanRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPegawais::route('/'),
            'create' => Pages\CreatePegawai::route('/create'),
            'edit' => Pages\EditPegawai::route('/{record}/edit'),
        ];
    }

    public static function getPermissionPrefixes(): array
    {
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