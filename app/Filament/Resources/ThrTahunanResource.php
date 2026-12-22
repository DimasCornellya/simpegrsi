<?php
namespace App\Filament\Resources;

use App\Filament\Resources\ThrTahunanResource\Pages;
use App\Models\ThrTahunan;
use BezhanSalleh\FilamentShield\Contracts\HasShieldPermissions;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ThrTahunanResource extends Resource implements HasShieldPermissions {
    protected static ?string $model = ThrTahunan::class;

    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';

    protected static ?string $navigationGroup = 'Gaji';
    protected static ?string $navigationLabel = 'THR Pegawai';
    protected static ?string $modelLabel      = 'THR Pegawai';

    public static function form(Form $form): Form {
        return $form
            ->schema([
                Forms\Components\Select::make('no_induk')
                    ->label('Pegawai')
                    ->relationship('pegawai', 'nama_lengkap')
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\TextInput::make('periode_tahun')
                    ->label('Tahun Periode')
                    ->numeric()
                    ->required()
                    ->default(date('Y')),
                Forms\Components\TextInput::make('jumlah_thr')
                    ->label('Jumlah THR')
                    ->numeric()
                    ->required()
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
                    ->label('Pegawai')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('periode_tahun')
                    ->label('Periode Tahun')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('jumlah_thr')
                    ->label('Nominal')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\Filter::make('tahun')
                    ->form([
                        Forms\Components\Select::make('tahun')
                            ->label('Tahun')
                            ->options(function () {
                                $years = ThrTahunan::select('periode_tahun')
                                    ->whereNotNull('periode_tahun')
                                    ->distinct()
                                    ->pluck('periode_tahun');
                                return $years->combine($years);
                            })
                            ->searchable()
                            ->placeholder('Pilih Tahun')
                            ->reactive()
                            ->afterStateUpdated(fn(Forms\Components\Select $component, $state) =>
                                $component->getTable()->query->when($state, function (Builder $query, $state) {
                                    $query->where('periode_tahun', $state);
                                })),
                    ])->query(fn(Builder $query, array $data) => $query->when($data['tahun'] ?? null, function (Builder $query, $state) {
                    $query->where('periode_tahun', $state);
                }))->default(fn() => date('Y')),
            ])
            ->defaultSort('periode_tahun', 'desc')
            ->actions([
                Tables\Actions\Action::make('lihatDetail')
                    ->label('Lihat Detail')
                    ->icon('heroicon-o-eye')
                    ->color('secondary')
                    ->modalContent(fn($record) => view('filament.modals.detail-thr', ['thr' => $record]))
                    ->modalSubmitAction(false),
                Tables\Actions\Action::make('cetakSlip')
                    ->label('Cetak Slip THR')
                    ->icon('heroicon-o-printer')
                    ->color('success')
                    ->url(fn($record) => route('slip-thr.cetak', $record->id))
                    ->openUrlInNewTab(),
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
            'index'  => Pages\ListThrTahunans::route('/'),
            'create' => Pages\CreateThrTahunan::route('/create'),
            'edit'   => Pages\EditThrTahunan::route('/{record}/edit'),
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
