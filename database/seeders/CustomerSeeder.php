<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = [
            [
                'nama' => 'Renjun',
                'email' => 'leff89@gmail.com',
                'nomor_hp' => '081328793705',
                'alamat' => 'Jl. Gajah Mada No. 12, Pontianak',
            ],
            [
                'nama' => 'Haechan',
                'email' => 'fullsun@yahoo.com',
                'nomor_hp' => '085244330606',
                'alamat' => 'Jl. Sungai Raya Dalam, Gg. Pelangi',
            ],
            [
                'nama' => 'Mark Lee',
                'email' => 'mark.lee@gmail.com',
                'nomor_hp' => '081255661270',
                'alamat' => 'Jl. Ahmad Yani (Dekat Untan)',
            ],
            [
                'nama' => 'Jaemin',
                'email' => 'nana.nct@gmail.com',
                'nomor_hp' => '082199001314',
                'alamat' => 'Jl. Purnama 1, Purnama Agung 7',
            ],
            [
                'nama' => 'Jeno',
                'email' => 'jeno.lee@gmail.com',
                'nomor_hp' => '089677882304',
                'alamat' => 'Jl. Paris Haji Husin II (Paris 2)',
            ],
            [
                'nama' => 'Chenle',
                'email' => 'rich.le@gmail.com',
                'nomor_hp' => '081266770001',
                'alamat' => 'Jl. Tanjungpura No. 168',
            ],
        ];

        foreach ($customers as $data) {
            Customer::updateOrCreate(
                ['email' => $data['email']], 
                $data
            );
        }
    }
}