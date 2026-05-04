<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClotheSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = ['Formal', 'Casual', 'Sport'];

        foreach ($categories as $cat) {
            \App\Models\Clothe::create([
                'nama_pakaian' => "Baju $cat",
                'ukuran' => 'L',
                'harga' => 150000,
                'stok' => 10,
            ]);
        }
    }
}
