<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Kategori; 

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([ 
            'nama' => 'Administrator', 
            'email' => 'admin@admin.com', 
            'role' => '1',
            'status' => 1, 
            'hp' => '0812345678901', 
            'password' => bcrypt('admin123'), 
        ]);
            User::create([ 
            'nama' => 'zahra', 
            'email' => 'zahra@gmail.com', 
            'role' => '0', 
            'status' => 1, 
            'hp' => '081234567892', 
            'password' => bcrypt('zahra123'),
        ]);
        #data kategori
        Kategori::create([ 
        'nama_kategori' => 'Brownies', 
        ]); 
        Kategori::create([ 
        'nama_kategori' => 'Combro', 
        ]); 
        Kategori::create([ 
        'nama_kategori' => 'Dawet', 
        ]); 
        Kategori::create([ 
        'nama_kategori' => 'Mochi', 
        ]); 
        Kategori::create([ 
        'nama_kategori' => 'Wingko', 
        ]); 
    }
}