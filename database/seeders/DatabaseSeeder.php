<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@titipinaja.test'],
            [
                'name' => 'Admin TitipinAja',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '081200000001',
            ]
        );

        User::updateOrCreate(
            ['email' => 'budi@titipinaja.test'],
            [
                'name' => 'Budi Penjual',
                'password' => Hash::make('password'),
                'role' => 'user',
                'phone' => '081200000002',
            ]
        );

        User::updateOrCreate(
            ['email' => 'siti@titipinaja.test'],
            [
                'name' => 'Siti Pembeli',
                'password' => Hash::make('password'),
                'role' => 'user',
                'phone' => '081200000003',
            ]
        );

        $categories = [
            'Elektronik',
            'Fashion',
            'Makanan & Minuman',
            'Jasa Titip',
            'Buku & Alat Kuliah',
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(
                ['slug' => Str::slug($cat)],
                ['name' => $cat]
            );
        }
    }
}