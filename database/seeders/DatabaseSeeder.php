<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use App\Models\Member;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('Password123!'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'petugas@example.com'],
            [
                'name' => 'Petugas Kasir',
                'password' => Hash::make('Password123!'),
                'role' => 'petugas',
            ]
        );

        // Create sample products
        Product::updateOrCreate(
            ['name' => 'Kopi Arabica'],
            [
                'description' => 'Kopi arabica premium dari Sumatera',
                'price' => 35000,
                'stock' => 50,
            ]
        );

        Product::updateOrCreate(
            ['name' => 'Teh Hijau'],
            [
                'description' => 'Teh hijau organik import',
                'price' => 25000,
                'stock' => 75,
            ]
        );

        Product::updateOrCreate(
            ['name' => 'Cokelat Panas'],
            [
                'description' => 'Minuman cokelat premium',
                'price' => 28000,
                'stock' => 40,
            ]
        );

        Product::updateOrCreate(
            ['name' => 'Kopi Susu'],
            [
                'description' => 'Kopi dengan susu kental manis',
                'price' => 20000,
                'stock' => 100,
            ]
        );

        Product::updateOrCreate(
            ['name' => 'Matcha Latte'],
            [
                'description' => 'Minuman matcha berkualitas tinggi',
                'price' => 32000,
                'stock' => 60,
            ]
        );

        // Create sample member
        Member::updateOrCreate(
            ['phone' => '081234567890'],
            [
                'name' => 'Budi Santoso',
                'points' => 0,
                'purchase_count' => 0,
            ]
        );

        Member::updateOrCreate(
            ['phone' => '082345678901'],
            [
                'name' => 'Siti Nurhaliza',
                'points' => 0,
                'purchase_count' => 0,
            ]
        );
    }
}
