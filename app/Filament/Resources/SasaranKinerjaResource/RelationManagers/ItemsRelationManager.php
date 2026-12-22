<?php
namespace App\Filament\Resources\SasaranKinerjaResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class ItemsRelationManager extends RelationManager {
    protected static string $relationship = 'items';

    protected static ?string $title = 'Item Sasaran Kinerja';

    public function form(Form $form): Form {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama_item')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Select::make('id_bidang')
                    ->label('Bidang')
                    ->relationship('bidang', 'nama_bidang'),
                Forms\Components\Textarea::make('deskripsi')
                    ->label('Deskripsi')
                    ->columnSpan('full'),
                Forms\Components\TextInput::make('target')
                    ->numeric()
                    ->default(100)
                    ->suffix('%')
                    ->required(),
            ])->columns(1);
    }

    public function table(Table $table): Table {
        return $table
            ->recordTitleAttribute('nama_item')
            ->columns([
                Tables\Columns\TextColumn::make('nama_item')
                    ->label('Nama Item Sasaran Kinerja')
                    ->searchable(),
                Tables\Columns\TextColumn::make('bidang.nama_bidang')
                    ->label('Bidang'),
                Tables\Columns\TextColumn::make('deskripsi')
                    ->label('Deskripsi')
                    ->limit(50),
                Tables\Columns\TextColumn::make('target')
                    ->label('Target')
                    ->suffix('%'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('id_bidang')
                    ->label('Bidang')
                    ->relationship('bidang', 'nama_bidang'),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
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
