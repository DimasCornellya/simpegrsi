<?php
namespace App\Filament\Resources\PegawaiResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class RiwayatDiklatRelationManager extends RelationManager {
    protected static string $relationship = 'riwayat_diklat';

    public function form(Form $form): Form {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama_diklat')
                    ->label('Nama Diklat')
                    ->required(),
                Forms\Components\TextInput::make('penyelenggara')
                    ->label('Penyelenggara')
                    ->required(),
                Forms\Components\TextInput::make('tahun_diklat')
                    ->label('Tahun Diklat')
                    ->required()
                    ->numeric(),
            ])->columns(1);
    }

    public function table(Table $table): Table {
        return $table
            ->recordTitleAttribute('no_induk')
            ->columns([
                Tables\Columns\TextColumn::make('nama_diklat')
                    ->label('Nama Diklat')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('penyelenggara')
                    ->label('Penyelenggara')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('tahun_diklat')
                    ->label('Tahun Diklat')
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('Tambah Riwayat Diklat'),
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
