<?php

namespace Database\Seeders;

use App\Models\Barber;
use App\Models\Customer;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@sharpcut.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Kasir',
            'email' => 'kasir@sharpcut.test',
            'password' => Hash::make('password'),
            'role' => 'kasir',
        ]);

        foreach ([
            ['Potong Rambut', 35000, 30],
            ['Cukur Jenggot', 20000, 15],
            ['Hair Coloring', 120000, 90],
        ] as [$name, $price, $duration]) {
            Service::create(['name' => $name, 'price' => $price, 'duration_minutes' => $duration]);
        }

        Barber::create(['name' => 'Rizky', 'phone' => '081200000001']);
        Barber::create(['name' => 'Fajar', 'phone' => '081200000002']);

        Customer::create(['name' => 'Budi', 'phone' => '081300000001']);
        $this->call(TransactionSeeder::class);
    }
}
