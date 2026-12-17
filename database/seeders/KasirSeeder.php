<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class KasirSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            $daftarKasir = [
                [
                    'nama' => 'Rizky Ramadhan',
                    'username' => 'kasir',
                    'email' => 'kasir@viamart.local',
                    'password' => 'kasir123',
                    'jenis_kelamin' => 'L',
                ],
                [
                    'nama' => 'Selvia',
                    'username' => 'selvia',
                    'email' => 'selvia@viamart.local',
                    'password' => 'Kasir123!',
                    'jenis_kelamin' => 'P',
                ],
                [
                    'nama' => 'Kimy',
                    'username' => 'kimy',
                    'email' => 'kimy@viamart.local',
                    'password' => 'Kasir123!',
                    'jenis_kelamin' => 'L',
                ],
                [
                    'nama' => 'Arif',
                    'username' => 'arif',
                    'email' => 'arif@viamart.local',
                    'password' => 'Kasir123!',
                    'jenis_kelamin' => 'L',
                ],
            ];

            foreach ($daftarKasir as $data) {

                // Cari karyawan.
                $karyawan = DB::table('karyawan')
                    ->where('nama_karyawan', $data['nama'])
                    ->first();

                // Buat karyawan jika belum ada.
                if (!$karyawan) {
                    $idKaryawan = DB::table('karyawan')
                        ->insertGetId([
                            'nama_karyawan' => $data['nama'],
                            'jenis_kelamin' => $data['jenis_kelamin'],
                            'alamat' => null,
                            'telepon' => null,
                            'jabatan' => 'Kasir',
                        ]);
                } else {
                    $idKaryawan = $karyawan->id_karyawan;
                }

                // Cari akun berdasarkan username.
                $user = DB::table('users')
                    ->where('username', $data['username'])
                    ->first();

                if ($user) {

                    // Hubungkan akun yang sudah ada.
                    // Password dan email lama tidak diubah.
                    DB::table('users')
                        ->where('id', $user->id)
                        ->update([
                            'id_karyawan' => $idKaryawan,
                            'updated_at' => now(),
                        ]);

                } else {

                    // Buat akun baru.
                    DB::table('users')->insert([
                        'name' => $data['nama'],
                        'username' => $data['username'],
                        'email' => $data['email'],
                        'password' => Hash::make($data['password']),
                        'role' => 'kasir',
                        'id_karyawan' => $idKaryawan,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        });
    }
}
