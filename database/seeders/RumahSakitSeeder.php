<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class RumahSakitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\RumahSakit::create([
            'nama_rumah_sakit' => 'RS Harapan',
            'alamat' => 'Bandung',
            'email' => 'rs@harapan.com',
            'telepon' => '022123456'
        ]);
    }
}