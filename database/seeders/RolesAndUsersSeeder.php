<?php

namespace Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class RolesAndUsersSeeder extends Seeder
{
    public function run(): void
    {
        $roles = collect(['supervisor', 'stafresepsionis', 'tamu'])->mapWithKeys(function ($name) {
            $role = Role::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
            return [$name => $role];
        });

        $users = [
            // Supervisor (1)
            [
                'name'            => 'Supervisor Sindang',
                'email'           => 'supervisor@gmail.com',
                'no_telp'         => '081234567890',
                'alamat'          => 'Jl. Sindang Restu No. 1, Cianjur',
                'tanggal_lahir'   => '1990-05-12',
                'role'            => 'supervisor',
            ],

            // Staf Resepsionis (2)
            [
                'name'            => 'Resepsionis A',
                'email'           => 'resepsionis.a@gmail.com',
                'no_telp'         => '081111111111',
                'alamat'          => 'Jl. Cianjur Indah No. 10',
                'tanggal_lahir'   => '1998-01-20',
                'role'            => 'stafresepsionis',
            ],
            [
                'name'            => 'Resepsionis B',
                'email'           => 'resepsionis.b@gmail.com',
                'no_telp'         => '081222222222',
                'alamat'          => 'Jl. Cianjur Asri No. 22',
                'tanggal_lahir'   => '1999-07-14',
                'role'            => 'stafresepsionis',
            ],

            // Tamu (4)
            [
                'name'            => 'Tamu 1',
                'email'           => 'tamu1@gmail.com',
                'no_telp'         => '081333333333',
                'alamat'          => 'Bandung',
                'tanggal_lahir'   => '2000-03-01',
                'role'            => 'tamu',
            ],
            [
                'name'            => 'Tamu 2',
                'email'           => 'tamu2@gmail.com',
                'no_telp'         => '081444444444',
                'alamat'          => 'Jakarta',
                'tanggal_lahir'   => '1997-11-10',
                'role'            => 'tamu',
            ],
            [
                'name'            => 'Tamu 3',
                'email'           => 'tamu3@gmail.com',
                'no_telp'         => '081555555555',
                'alamat'          => 'Bogor',
                'tanggal_lahir'   => '1995-09-25',
                'role'            => 'tamu',
            ],
            [
                'name'            => 'Tamu 4',
                'email'           => 'tamu4@gmail.com',
                'no_telp'         => '081666666666',
                'alamat'          => 'Sukabumi',
                'tanggal_lahir'   => '2001-12-02',
                'role'            => 'tamu',
            ],
        ];

        foreach ($users as $u) {
            $user = User::firstOrCreate(
                ['email' => $u['email']],
                [
                    'name'              => $u['name'],
                    'no_telp'           => $u['no_telp'],
                    'alamat'            => $u['alamat'],
                    'tanggal_lahir'     => $u['tanggal_lahir'],
                    'email_verified_at' => Carbon::now(),
                    'password'          => Hash::make('password'),
                    'remember_token'    => Str::random(10),
                ]
            );

            if (! $user->hasRole($u['role'])) {
                $user->assignRole($u['role']);
            }
        }
    }
}
