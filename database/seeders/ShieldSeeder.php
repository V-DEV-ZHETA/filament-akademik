<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use BezhanSalleh\FilamentShield\Support\Utils;
use Spatie\Permission\PermissionRegistrar;

class ShieldSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $rolesWithPermissions = '[{"name":"super_admin","guard_name":"web","permissions":["view_absensi","view_any_absensi","create_absensi","update_absensi","restore_absensi","restore_any_absensi","replicate_absensi","reorder_absensi","delete_absensi","delete_any_absensi","force_delete_absensi","force_delete_any_absensi","view_absensi::guru","view_any_absensi::guru","create_absensi::guru","update_absensi::guru","restore_absensi::guru","restore_any_absensi::guru","replicate_absensi::guru","reorder_absensi::guru","delete_absensi::guru","delete_any_absensi::guru","force_delete_absensi::guru","force_delete_any_absensi::guru","view_guru","view_any_guru","create_guru","update_guru","restore_guru","restore_any_guru","replicate_guru","reorder_guru","delete_guru","delete_any_guru","force_delete_guru","force_delete_any_guru","view_jadwal","view_any_jadwal","create_jadwal","update_jadwal","restore_jadwal","restore_any_jadwal","replicate_jadwal","reorder_jadwal","delete_jadwal","delete_any_jadwal","force_delete_jadwal","force_delete_any_jadwal","view_kelas","view_any_kelas","create_kelas","update_kelas","restore_kelas","restore_any_kelas","replicate_kelas","reorder_kelas","delete_kelas","delete_any_kelas","force_delete_kelas","force_delete_any_kelas","view_mapel","view_any_mapel","create_mapel","update_mapel","restore_mapel","restore_any_mapel","replicate_mapel","reorder_mapel","delete_mapel","delete_any_mapel","force_delete_mapel","force_delete_any_mapel","view_nilai","view_any_nilai","create_nilai","update_nilai","restore_nilai","restore_any_nilai","replicate_nilai","reorder_nilai","delete_nilai","delete_any_nilai","force_delete_nilai","force_delete_any_nilai","view_role","view_any_role","create_role","update_role","delete_role","delete_any_role","view_siswa","view_any_siswa","create_siswa","update_siswa","restore_siswa","restore_any_siswa","replicate_siswa","reorder_siswa","delete_siswa","delete_any_siswa","force_delete_siswa","force_delete_any_siswa","view_user","view_any_user","create_user","update_user","restore_user","restore_any_user","replicate_user","reorder_user","delete_user","delete_any_user","force_delete_user","force_delete_any_user","page_Profile","widget_AktivitasTerbaru","widget_DataAkademik","widget_DataAnalytic","widget_RecentActivity"]}]';
        $directPermissions = '[]';

        static::makeRolesWithPermissions($rolesWithPermissions);
        static::makeDirectPermissions($directPermissions);

        $this->command->info('Shield Seeding Completed.');
    }

    protected static function makeRolesWithPermissions(string $rolesWithPermissions): void
    {
        if (! blank($rolePlusPermissions = json_decode($rolesWithPermissions, true))) {
            /** @var Model $roleModel */
            $roleModel = Utils::getRoleModel();
            /** @var Model $permissionModel */
            $permissionModel = Utils::getPermissionModel();

            foreach ($rolePlusPermissions as $rolePlusPermission) {
                $role = $roleModel::firstOrCreate([
                    'name' => $rolePlusPermission['name'],
                    'guard_name' => $rolePlusPermission['guard_name'],
                ]);

                if (! blank($rolePlusPermission['permissions'])) {
                    $permissionModels = collect($rolePlusPermission['permissions'])
                        ->map(fn ($permission) => $permissionModel::firstOrCreate([
                            'name' => $permission,
                            'guard_name' => $rolePlusPermission['guard_name'],
                        ]))
                        ->all();

                    $role->syncPermissions($permissionModels);
                }
            }
        }
    }

    public static function makeDirectPermissions(string $directPermissions): void
    {
        if (! blank($permissions = json_decode($directPermissions, true))) {
            /** @var Model $permissionModel */
            $permissionModel = Utils::getPermissionModel();

            foreach ($permissions as $permission) {
                if ($permissionModel::whereName($permission)->doesntExist()) {
                    $permissionModel::create([
                        'name' => $permission['name'],
                        'guard_name' => $permission['guard_name'],
                    ]);
                }
            }
        }
    }
}
