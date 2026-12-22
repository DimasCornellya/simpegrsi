<?php
namespace App\Filament\Resources;

use App\Filament\Resources\Pph21BulananResource\Pages;
use App\Models\Pph21Bulanan;
use BezhanSalleh\FilamentShield\Contracts\HasShieldPermissions;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class Pph21BulananResource extends Resource implements HasShieldPermissions {
    protected static ?string $model = Pph21Bulanan::class;

    protected static ?string $navigationIcon = 'heroicon-o-circle-stack';

    protected static ?string $navigationGroup = 'Potongan';

    protected static ?string $navigationLabel = 'Potongan PPh 21';

    public static function form(Form $form): Form {
        return $form
            ->schema([
                Forms\Components\Select::make('no_induk')
                    ->relationship('pegawai', 'nama_lengkap')
                    ->required()
                    ->searchable()
                    ->label('Nama Pegawai'),
                Forms\Components\DatePicker::make('periode')
                    ->label('Periode')
                    ->default(now())
                    ->required(),
                Forms\Components\TextInput::make('jumlah_pph21')
                    ->label('Jumlah PPh 21')
                    ->required()
                    ->numeric()
                    ->prefix('Rp')
                    ->mask(\Filament\Support\RawJs::make(<<<'JS'
                        $money($input, ',', '.', 0)
                    JS))
                    ->stripCharacters(['.'])
                    ->dehydrateStateUsing(fn(string$state):string=>str_replace('.','',$state)),
            ])->columns(1);
    }

    public static function table(Table $table): Table {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('pegawai.nama_lengkap')
                    ->label('Nama Pegawai')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('periode')
                    ->label('Periode')
                    ->formatStateUsing(fn($state) => Carbon::parse($state)->translatedFormat('F Y'))
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('jumlah_pph21')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->label('Jumlah PPh 21'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('no_induk')
                    ->relationship('pegawai', 'nama_lengkap')
                    ->searchable()
                    ->preload()
                    ->label('Pegawai'),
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

    public static function getRelations(): array {
        return [
            //
        ];
    }

    public static function getPages(): array {
        return [
            'index'  => Pages\ListPph21Bulanans::route('/'),
            'create' => Pages\CreatePph21Bulanan::route('/create'),
            'edit'   => Pages\EditPph21Bulanan::route('/{record}/edit'),
        ];
    }

    public static function getPermissionPrefixes(): array {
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
