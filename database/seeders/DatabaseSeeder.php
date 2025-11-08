<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Tugas;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $usersData = [
            [
                'nama' => 'Budi Santoso',
                'email' => 'budi@example.com',
                'jabatan' => 'Admin',
                'password' => ''
            ],
            [
                'nama' => 'Siti Aminah',
                'email' => 'siti@example.com',
                'jabatan' => 'Karyawan',
            ],
            [
                'nama' => 'Andi Pratama',
                'email' => 'andi@example.com',
                'jabatan' => 'Karyawan',
            ],
            [
                'nama' => 'Dewi Lestari',
                'email' => 'dewi@example.com',
                'jabatan' => 'Karyawan',
            ],
            [
                'nama' => 'Rizky Hidayat',
                'email' => 'rizky@example.com',
                'jabatan' => 'Karyawan',
            ],
        ];

        $tugasData = [
            'Menyusun laporan keuangan bulanan',
            'Menginput data absensi karyawan',
            'Membuat presentasi untuk meeting mingguan',
            'Mengatur jadwal rapat dengan klien',
            'Melakukan backup database sistem',
        ];

        foreach ($usersData as $i => $data) {
            $user = User::create([
                'nama' => $data['nama'],
                'email' => $data['email'],
                'jabatan' => $data['jabatan'],
                'password' => Hash::make('password'),
                'is_tugas' => true,
            ]);

            Tugas::create([
                'user_id' => $user->id,
                'tugas' => $tugasData[$i],
                'tanggal_mulai' => now()->addDays($i),
                'tanggal_selesai' => now()->addDays($i + 5),
            ]);
        }
    }
}
