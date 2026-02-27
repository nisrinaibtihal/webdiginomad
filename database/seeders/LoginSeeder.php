<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Spatie\Permission\Models\Permission;


class LoginSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'view karyawans',
            'create karyawans',
            'edit karyawans',
            'delete karyawans',
            'view absensis',
            'create absensis',
            'edit absensis',
            'delete absensis',
            'view gajih',
            'create gajih',
            'edit gajih',
            'delete gajih',
            'view jadwals',
            'create jadwals',
            'edit jadwals',
            'delete jadwals',
            'view penilaians',
            'create penilaians',
            'edit penilaians',
            'delete penilaians',
            'view event',
            'create event',
            'edit event',
            'delete event', 
        ];
        
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $userRole = Role::firstOrCreate(['name' => 'user']);

        foreach($permissions as $permission ){
            Permission::firstOrCreate(['name' => $permission]);
        }
        $adminRole->givePermissionTo($permissions);
        $userRole->givePermissionTo([
            'view penilaians',
            'view jadwals',
            'view absensis',
            'view gajih',
            'view event',
        ]);

        $admin = User::create([
            'name' => Str::random(10),
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
        ]);
        $admin->assignRole('admin');

        $user = User::create([
            'name' => Str::random(10),
            'email' => 'niku@gmail.com',
            'password' => Hash::make('123hh'),
        ]);

        $user->assignRole('user');

    }
}
