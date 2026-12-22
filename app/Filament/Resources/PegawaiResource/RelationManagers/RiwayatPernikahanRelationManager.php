<?php
namespace App\Filament\Resources\PegawaiResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class RiwayatPernikahanRelationManager extends RelationManager {
    protected static string $relationship = 'riwayat_pernikahan';

    public function form(Form $form): Form {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama_lengkap')
                    ->label('Nama Lengkap')
                    ->required(),
                Forms\Components\TextInput::make('kab_lahir')
                    ->label('Kabupaten Lahir')
                    ->required(),
                Forms\Components\DatePicker::make('tgl_lahir')
                    ->label('Tanggal Lahir')
                    ->native(false)
                    ->displayFormat('d-m-Y')
                    ->required(),
                Forms\Components\TextInput::make('pekerjaan')
                    ->label('Pekerjaan')
                    ->required(),
                Forms\Components\DatePicker::make('tgl_menikah')
                    ->label('Tanggal Menikah')
                    ->native(false)
                    ->displayFormat('d-m-Y')
                    ->required(),
                Forms\Components\TextInput::make('pendidikan_terakhir')
                    ->label('Pendidikan Terakhir')
                    ->required(),
            ]);
    }

    public function table(Table $table): Table {
        return $table
            ->recordTitleAttribute('no_induk')
            ->columns([
                Tables\Columns\TextColumn::make('nama_lengkap')
                    ->label('Nama Lengkap')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('ttl')
                    ->label('TTL')
                    ->getStateUsing(function ($record) {
                        return $record->kab_lahir . ', ' . \Carbon\Carbon::parse($record->tgl_lahir)->format('d-m-Y');
                    })
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('pekerjaan')
                    ->label('Pekerjaan')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('tgl_menikah')
                    ->label('Tanggal Menikah')
                    ->searchable()
                    ->getStateUsing(function ($record) {
                        return \Carbon\Carbon::parse($record->tgl_menikah)->format('d-m-Y');
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('pendidikan_terakhir')
                    ->label('Pendidikan Terakhir')
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('Tambah Riwayat Pernikahan'),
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
