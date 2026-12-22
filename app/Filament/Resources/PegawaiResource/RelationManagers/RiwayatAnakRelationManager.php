<?php
namespace App\Filament\Resources\PegawaiResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class RiwayatAnakRelationManager extends RelationManager {
    protected static string $relationship = 'riwayat_anak';

    public function form(Form $form): Form {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama_anak')
                    ->label('Nama Anak')
                    ->required(),
                Forms\Components\Select::make('jk_anak')
                    ->label('Jenis Kelamin')
                    ->options([
                        'L' => 'Laki-laki',
                        'P' => 'Perempuan',
                    ])
                    ->required(),
                Forms\Components\TextInput::make('kab_lahir')
                    ->label('Kabupaten Lahir')
                    ->required(),
                Forms\Components\DatePicker::make('tgl_lahir')
                    ->label('Tanggal Lahir')
                    ->displayFormat('d-m-Y')
                    ->native(false)
                    ->required(),
                Forms\Components\Select::make('status')
                    ->label('Status')
                    ->options([
                        'Anak Kandung' => 'Anak Kandung',
                        'Anak Angkat'  => 'Anak Angkat',
                    ])
                    ->required(),
            ])->columns(1);
    }

    public function table(Table $table): Table {
        return $table
            ->recordTitleAttribute('no_induk')
            ->columns([
                Tables\Columns\TextColumn::make('nama_anak')
                    ->label('Nama Anak')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('jk_anak')
                    ->label('Jenis Kelamin')
                    ->getStateUsing(function ($record) {
                        return $record->jk_anak == 'L' ? 'Laki-laki' : 'Perempuan';
                    })
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('ttl')
                    ->label('TTL')
                    ->getStateUsing(function ($record) {
                        return $record->kab_lahir . ', ' . \Carbon\Carbon::parse($record->tgl_lahir)->format('d-m-Y');
                    })
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('Tambah Riwayat Anak'),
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
