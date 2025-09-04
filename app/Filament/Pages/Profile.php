<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Illuminate\Support\Facades\Auth;

class Profile extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-user';

    protected static string $view = 'filament.pages.profile';

    protected static ?string $navigationLabel = 'Profil';

    protected static ?string $title = 'Profil Saya';

    public function infolist(Infolist $infolist): Infolist
    {
        $user = Auth::user()->load(['guru', 'siswa.kelas', 'roles']);

        return $infolist
            ->schema([
                Section::make('Informasi Pengguna')
                    ->schema([
                        TextEntry::make('name')
                            ->label('Nama'),
                        TextEntry::make('email')
                            ->label('Email'),
                        TextEntry::make('email_verified_at')
                            ->label('Email Diverifikasi')
                            ->dateTime(),
                    ]),

                Section::make('Peran')
                    ->schema([
                        RepeatableEntry::make('roles')
                            ->label('')
                            ->schema([
                                TextEntry::make('name')
                                    ->label('Peran'),
                            ])
                            ->columns(1),
                    ]),

                Section::make('Informasi Guru')
                    ->schema([
                        TextEntry::make('guru.nip')
                            ->label('NIP'),
                        TextEntry::make('guru.nama')
                            ->label('Nama Guru'),
                        TextEntry::make('guru.email')
                            ->label('Email Guru'),
                        TextEntry::make('guru.no_telp')
                            ->label('No. Telepon'),
                        TextEntry::make('guru.alamat')
                            ->label('Alamat'),
                        TextEntry::make('guru.tanggal_lahir')
                            ->label('Tanggal Lahir')
                            ->date(),
                        TextEntry::make('guru.jenis_kelamin')
                            ->label('Jenis Kelamin'),
                        TextEntry::make('guru.pendidikan_terakhir')
                            ->label('Pendidikan Terakhir'),
                    ])
                    ->visible(fn () => $user->guru !== null),

                Section::make('Informasi Siswa')
                    ->schema([
                        TextEntry::make('siswa.nis')
                            ->label('NIS'),
                        TextEntry::make('siswa.nama')
                            ->label('Nama Siswa'),
                        TextEntry::make('siswa.email')
                            ->label('Email Siswa'),
                        TextEntry::make('siswa.no_telp')
                            ->label('No. Telepon'),
                        TextEntry::make('siswa.alamat')
                            ->label('Alamat'),
                        TextEntry::make('siswa.tanggal_lahir')
                            ->label('Tanggal Lahir')
                            ->date(),
                        TextEntry::make('siswa.jenis_kelamin')
                            ->label('Jenis Kelamin'),
                        TextEntry::make('siswa.kelas.nama_kelas')
                            ->label('Kelas'),
                    ])
                    ->visible(fn () => $user->siswa !== null),
            ])
            ->state($user->toArray());
    }
}
