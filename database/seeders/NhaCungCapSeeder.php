<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\NhaCungCap;

class NhaCungCapSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        NhaCungCap::create([
            'ma_nha_cung_cap'   => 'NCC001',
            'ten_nha_cung_cap'  => 'Công ty Thực phẩm A',
            'dia_chi'           => 'TP.HCM',
            'so_dien_thoai'     => '0909000001',
            'email'             => 'ncc1@example.com',
        ]);

        NhaCungCap::create([
            'ma_nha_cung_cap'   => 'NCC002',
            'ten_nha_cung_cap'  => 'Nhà phân phối B',
            'dia_chi'           => 'TP.HCM',
            'so_dien_thoai'     => '0909000002',
        ]);
    }
}
