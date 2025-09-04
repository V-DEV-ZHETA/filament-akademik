<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use App\Models\Guru;
use App\Models\Siswa;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function afterSave(): void
    {
        $user = $this->record;
        $data = $this->data;

        // Convert role IDs to role names
        $roleMap = [
            1 => 'admin',
            2 => 'Guru',  // Fixed: Role ID 2 should be Guru
            3 => 'Siswa', // Fixed: Role ID 3 should be Siswa
            4 => 'staff',
        ];
        
        $roleNames = array_map(fn($id) => $roleMap[$id] ?? null, $data['roles']);
        $roleNames = array_filter($roleNames); // Remove null values

        // Handle Guru record
        if (in_array('Guru', $roleNames)) {
            // Check if guru data exists before creating/updating
            if (isset($data['guru']) && !empty($data['guru']['nip'])) {
                if ($user->guru) {
                    // Update existing Guru record
                    $user->guru->update([
                        'nip' => $data['guru']['nip'],
                        'nama' => $data['guru']['nama'],
                        'email' => $data['guru']['email'],
                        'no_telp' => $data['guru']['no_telp'] ?? null,
                        'alamat' => $data['guru']['alamat'] ?? null,
                        'tanggal_lahir' => $data['guru']['tanggal_lahir'] ?? null,
                        'jenis_kelamin' => $data['guru']['jenis_kelamin'] ?? null,
                        'pendidikan_terakhir' => $data['guru']['pendidikan_terakhir'] ?? null,
                    ]);
                } else {
                    // Create new Guru record
                    $guru = Guru::create([
                        'nip' => $data['guru']['nip'],
                        'nama' => $data['guru']['nama'],
                        'email' => $data['guru']['email'],
                        'no_telp' => $data['guru']['no_telp'] ?? null,
                        'alamat' => $data['guru']['alamat'] ?? null,
                        'tanggal_lahir' => $data['guru']['tanggal_lahir'] ?? null,
                        'jenis_kelamin' => $data['guru']['jenis_kelamin'] ?? null,
                        'pendidikan_terakhir' => $data['guru']['pendidikan_terakhir'] ?? null,
                    ]);
                    
                    // Update the user with the guru_id
                    $user->update(['guru_id' => $guru->id]);
                }
            }
        } else {
            // Remove Guru record if role is removed
            if ($user->guru) {
                $user->guru->delete();
            }
        }

        // Handle Siswa record
        if (in_array('Siswa', $roleNames)) {
            // Check if siswa data exists before creating/updating
            if (isset($data['siswa']) && !empty($data['siswa']['nis'])) {
                if ($user->siswa) {
                    // Update existing Siswa record
                    $user->siswa->update([
                        'nis' => $data['siswa']['nis'],
                        'nama' => $data['siswa']['nama'],
                        'email' => $data['siswa']['email'],
                        'no_telp' => $data['siswa']['no_telp'] ?? null,
                        'alamat' => $data['siswa']['alamat'] ?? null,
                        'tanggal_lahir' => $data['siswa']['tanggal_lahir'] ?? null,
                        'jenis_kelamin' => $data['siswa']['jenis_kelamin'] ?? null,
                        'kelas_id' => $data['siswa']['kelas_id'],
                    ]);
                } else {
                    // Create new Siswa record
                    $siswa = Siswa::create([
                        'nis' => $data['siswa']['nis'],
                        'nama' => $data['siswa']['nama'],
                        'email' => $data['siswa']['email'],
                        'no_telp' => $data['siswa']['no_telp'] ?? null,
                        'alamat' => $data['siswa']['alamat'] ?? null,
                        'tanggal_lahir' => $data['siswa']['tanggal_lahir'] ?? null,
                        'jenis_kelamin' => $data['siswa']['jenis_kelamin'] ?? null,
                        'kelas_id' => $data['siswa']['kelas_id'],
                    ]);
                    
                    // Update the user with the siswa_id
                    $user->update(['siswa_id' => $siswa->id]);
                }
            }
        } else {
            // Remove Siswa record if role is removed
            if ($user->siswa) {
                $user->siswa->delete();
            }
        }
    }
}
