<?php namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReservasiSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('reservasi')->insert([
            [
                'pelanggan_id' => 1,
                'lapangan_id' => 1,
                'tanggal_reservasi' => '2026-09-25',
                'jam_mulai' => '10:00:00',
                'jam_selesai' => '11:00:00',
                'total_harga' => 75000,
                'status_reservasi' => 'lunas',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'pelanggan_id' => 2,
                'lapangan_id' => 2,
                'tanggal_reservasi' => '2026-09-26',
                'jam_mulai' => '13:00:00',
                'jam_selesai' => '15:00:00',
                'total_harga' => 170000,
                'status_reservasi' => 'menunggu',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}