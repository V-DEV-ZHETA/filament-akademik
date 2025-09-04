<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NilaiResource\Pages;
use App\Filament\Resources\NilaiResource\RelationManagers;
use App\Models\Nilai;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class NilaiResource extends Resource
{
    protected static ?string $model = Nilai::class;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $navigationGroup = 'Manajemen Akademik';

    protected static ?string $navigationLabel = 'Laporan Nilai Siswa';

    protected static ?string $pluralModelLabel = 'Nilai Siswa';

    protected static ?string $modelLabel = 'Nilai';

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        if ($user && $user->siswa_id) {
            // Student can only see their own grades
            $query->where('siswa_id', $user->siswa_id);
        } elseif ($user && $user->guru_id) {
            // Teacher can see grades for their subjects
            $query->where('guru_id', $user->guru_id);
        }
        // Admin can see all records

        return $query;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Nilai')
                    ->description('Lengkapi informasi nilai siswa')
                    ->schema([
                        Forms\Components\Select::make('siswa_id')
                            ->label('Siswa')
                            ->relationship('siswa', 'nama')
                            ->searchable()
                            ->preload()
                            ->required(),
                        
                        Forms\Components\Select::make('mapel_id')
                            ->label('Mata Pelajaran')
                            ->relationship('mapel', 'nama_mapel')
                            ->searchable()
                            ->preload()
                            ->required(),
                        
                        Forms\Components\Select::make('guru_id')
                            ->label('Guru')
                            ->relationship('guru', 'nama')
                            ->searchable()
                            ->preload()
                            ->required(),
                        
                        Forms\Components\TextInput::make('nilai_harian')
                            ->label('Nilai Harian')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(100)
                            ->required()
                            ->default(0),
                        
                        Forms\Components\TextInput::make('nilai_uts')
                            ->label('Nilai UTS')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(100)
                            ->required()
                            ->default(0),
                        
                        Forms\Components\TextInput::make('nilai_uas')
                            ->label('Nilai UAS')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(100)
                            ->required()
                            ->default(0),
                        
                        Forms\Components\TextInput::make('nilai_akhir')
                            ->label('Nilai Akhir')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(100)
                            ->default(0)
                            ->readOnly()
                            ->dehydrated()
                            ->helperText('Dihitung otomatis dari nilai harian, UTS, dan UAS'),
                        
                        Forms\Components\TextInput::make('grade')
                            ->label('Grade')
                            ->maxLength(2)
                            ->readOnly()
                            ->dehydrated()
                            ->helperText('Dihitung otomatis berdasarkan nilai akhir'),
                        
                        Forms\Components\Textarea::make('keterangan')
                            ->label('Keterangan')
                            ->maxLength(500)
                            ->rows(3)
                            ->readOnly()
                            ->dehydrated()
                            ->helperText('Dihitung otomatis berdasarkan grade')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('siswa.nama')
                    ->label('Siswa')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('siswa.kelas.nama_kelas')
                    ->label('Kelas')
                    ->searchable()
                    ->sortable()
                    ->badge(),

                Tables\Columns\TextColumn::make('mapel.nama_mapel')
                    ->label('Mata Pelajaran')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('guru.nama')
                    ->label('Guru')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('nilai_harian')
                    ->label('Harian')
                    ->suffix('%')
                    ->sortable(),

                Tables\Columns\TextColumn::make('nilai_uts')
                    ->label('UTS')
                    ->suffix('%')
                    ->sortable(),

                Tables\Columns\TextColumn::make('nilai_uas')
                    ->label('UAS')
                    ->suffix('%')
                    ->sortable(),

                Tables\Columns\TextColumn::make('nilai_akhir')
                    ->label('Akhir')
                    ->suffix('%')
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('grade')
                    ->label('Grade')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'A' => 'success',
                        'B' => 'info',
                        'C' => 'warning',
                        'D' => 'danger',
                        'E' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('siswa')
                    ->label('Siswa')
                    ->relationship('siswa', 'nama'),
                
                Tables\Filters\SelectFilter::make('mapel')
                    ->label('Mata Pelajaran')
                    ->relationship('mapel', 'nama_mapel'),
                
                Tables\Filters\SelectFilter::make('guru')
                    ->label('Guru')
                    ->relationship('guru', 'nama'),
                
                Tables\Filters\SelectFilter::make('grade')
                    ->label('Grade')
                    ->options([
                        'A' => 'A',
                        'B' => 'B',
                        'C' => 'C',
                        'D' => 'D',
                        'E' => 'E',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->color('primary'),
                Tables\Actions\DeleteAction::make()
                    ->color('danger'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('siswa.nama', 'asc');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListNilais::route('/'),
            'create' => Pages\CreateNilai::route('/create'),
            'edit' => Pages\EditNilai::route('/{record}/edit'),
        ];
    }
}
