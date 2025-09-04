<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Models\User;
use App\Models\Guru;
use App\Models\Siswa;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Forms\Components\Actions\Action;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationLabel = 'Kelola User';

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationGroup = 'Manajemen Pengguna';
    
    protected static ?string $navigationBadgeTooltip = 'The number of users';

    public static function getNavigationBadgeTooltip(): ?string
{
    return 'The number of users';
}

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('User Information')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('email')
                            ->email()
                            ->required()
                            ->maxLength(255),
                        DatePicker::make('email_verified_at'),
                        TextInput::make('password')
                            ->password()
                            ->required()
                            ->maxLength(255)
                            ->dehydrateStateUsing(fn ($state) => bcrypt($state))
                            ->visible(fn ($livewire) => $livewire instanceof Pages\CreateUser),
                    ]),
                
                Section::make('Role Assignment')
                    ->schema([
                        Select::make('roles')
                            ->multiple()
                            ->relationship('roles', 'name')
                            ->preload()
                            ->searchable()
                            ->required()
                            ->live()
                            ->createOptionAction(
                                fn (Action $action) => $action->modalWidth('3xl')
                            )
                            ->afterStateUpdated(function (Set $set, $state) {
                                $set('guru_id', null);
                                $set('siswa_id', null);
                            }),
                    ]),
                
                //SECTION GURU
                Section::make('Informasi Guru')
                    ->schema([
                        TextInput::make('guru.nip')
                            ->label('NIP')
                            ->required()
                            ->maxLength(20)
                            ->rules(['required', 'string', 'max:20', 'unique:gurus,nip']),
                        TextInput::make('guru.nama')
                            ->label('Nama Guru')
                            ->required()
                            ->maxLength(100),
                        TextInput::make('guru.email')
                            ->label('Email Guru')
                            ->email()
                            ->required()
                            ->maxLength(100)
                            ->rules(['required', 'email', 'max:100', 'unique:gurus,email']),
                        TextInput::make('guru.no_telp')
                            ->label('No. Telepon')
                            ->tel()
                            ->maxLength(20),
                        Textarea::make('guru.alamat')
                            ->label('Alamat')
                            ->maxLength(500)
                            ->columnSpanFull(),
                        DatePicker::make('guru.tanggal_lahir')
                            ->label('Tanggal Lahir'),
                        Select::make('guru.jenis_kelamin')
                            ->label('Jenis Kelamin')
                            ->options([
                                'L' => 'Laki-laki',
                                'P' => 'Perempuan',
                            ]),
                        TextInput::make('guru.pendidikan_terakhir')
                            ->label('Pendidikan Terakhir')
                            ->maxLength(50),
                    ])
                    ->visible(fn (Get $get): bool => 
                        self::hasRole($get('roles'), ['Guru'])
                    )
                    ->columns(2),
                
                //SECTION SISWA
                Section::make('Informasi Siswa')
                    ->schema([
                        TextInput::make('siswa.nis')
                            ->label('NIS')
                            ->required()
                            ->maxLength(20)
                            ->rules(['required', 'string', 'max:20', 'unique:siswas,nis']),
                        TextInput::make('siswa.nama')
                            ->label('Nama Siswa')
                            ->required()
                            ->maxLength(100),
                        TextInput::make('siswa.email')
                            ->label('Email Siswa')
                            ->email()
                            ->required()
                            ->maxLength(100)
                            ->rules(['required', 'email', 'max:100', 'unique:siswas,email']),
                        TextInput::make('siswa.no_telp')
                            ->label('No. Telepon')
                            ->tel()
                            ->maxLength(20),
                        Textarea::make('siswa.alamat')
                            ->label('Alamat')
                            ->maxLength(500)
                            ->columnSpanFull(),
                        DatePicker::make('siswa.tanggal_lahir')
                            ->label('Tanggal Lahir'),
                        Select::make('siswa.jenis_kelamin')
                            ->label('Jenis Kelamin')
                            ->options([
                                'L' => 'Laki-laki',
                                'P' => 'Perempuan',
                            ]),
                        Select::make('siswa.kelas_id')
                            ->label('Kelas')
                            ->relationship('siswa.kelas', 'nama_kelas')
                            ->required()
                            ->searchable()
                            ->preload(),
                    ])
                    ->visible(fn (Get $get): bool => 
                        self::hasRole($get('roles'), ['Siswa'])
                    )
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('email')
                    ->searchable(),
                TextColumn::make('email_verified_at')
                    ->dateTime()
                    ->sortable(),
                BadgeColumn::make('roles.name')
                    ->label('Roles')
                    ->formatStateUsing(fn ($state) => ucfirst($state))
                    ->colors([
                        'primary',
                        'success' => 'admin',
                        'warning' => 'guru',
                        'info' => 'siswa',
                        'danger' => 'staff',
                    ])
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('roles')
                    ->relationship('roles', 'name')
                    ->multiple()
                    ->preload()
                    ->searchable(),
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

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }

    protected static function hasRole($roles, array $roleNames): bool
    {
        if (empty($roles)) {
            return false;
        }

        if (is_numeric($roles[0])) {
            $roleMap = [
                1 => 'super_admin',
                2 => 'Guru', 
                3 => 'Siswa',  
            ];
            
            $userRoleNames = array_map(fn($id) => $roleMap[$id] ?? null, $roles);
            return !empty(array_intersect($userRoleNames, $roleNames));
        }

        return !empty(array_intersect($roles, $roleNames));
    }
}
