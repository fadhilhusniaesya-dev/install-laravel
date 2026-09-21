<?php namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LapanganSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('lapangan')->insert([
            [
                'nama_lapangan' => 'Lapangan 1',
                'jenis_lapangan' => 'Vinyl',
                'harga_per_jam' => 75000,
                'status' => 'tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lapangan' => 'Lapangan 2',
                'jenis_lapangan' => 'Sintetis',
                'harga_per_jam' => 85000,
                'status' => 'tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lapangan' => 'Lapangan 3',
                'jenis_lapangan' => 'Parquet',
                'harga_per_jam' => 100000,
                'status' => 'tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}