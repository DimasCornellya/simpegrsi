<?php
namespace App\Filament\Resources\PegawaiResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class BerkasRelationManager extends RelationManager {
    protected static string $relationship = 'berkas';

    protected static ?string $title = 'Berkas Pegawai';

    public function form(Form $form): Form {
        return $form
            ->schema([
                Forms\Components\Select::make('id_kategori_berkas')
                    ->required()
                    ->relationship('kategori_berkas', 'nama_kategori_berkas')
                    ->placeholder('Pilih Kategori Berkas'),
                Forms\Components\TextInput::make('nama_berkas')
                    ->required()
                    ->label('Nama Berkas')
                    ->placeholder('Nama Berkas'),
                Forms\Components\DatePicker::make('expired_at')
                    ->label('Masa Berlaku'),
                Forms\Components\FileUpload::make('file')
                    ->label('File')
                    ->placeholder('Berkas PDF atau Gambar')
                    ->acceptedFileTypes(['application/pdf', 'image/*'])
                    ->required()
                    ->directory('berkas')
                    ->getUploadedFileNameForStorageUsing(
                        fn (TemporaryUploadedFile $file, callable $get): string => sprintf('%s-%s-%s.%s',
                            $this->getRelationship()->getParent()->no_induk ?? 'unknown',
                            $get('nama_berkas') ?? 'berkas',
                            now()->format('YmdHis'),
                            $file->getClientOriginalExtension()
                        )
                    ),
            ])->columns(1);
    }

    public function table(Table $table): Table {
        return $table
            ->recordTitleAttribute('nama_berkas')
            ->columns([
                Tables\Columns\TextColumn::make('nama_berkas')
                    ->label('Nama Pegawai'),
                Tables\Columns\TextColumn::make('id_kategori_berkas')
                    ->label('Kategori Berkas')
                    ->getStateUsing(fn ($record) => $record->kategori_berkas->nama_kategori_berkas),
                Tables\Columns\TextColumn::make('nama_berkas')
                    ->label('Nama Berkas'),
                Tables\Columns\TextColumn::make('expired_at')
                    ->label('Masa Berlaku')
                    ->date('d F Y'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('id_kategori_berkas')
                    ->relationship('kategori_berkas', 'nama_kategori_berkas')
                    ->label('Kategori Berkas'),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('Tambah Berkas'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
