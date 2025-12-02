<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\NhanVien;
use App\Models\TaiKhoan;

class NhanVienSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = TaiKhoan::where('ten_dang_nhap', 'admin')->first();
        $nv1   = TaiKhoan::where('ten_dang_nhap', 'nv1')->first();

        NhanVien::create([
            'tai_khoan_id' => $admin->id,
            'ma_nhan_vien' => 'NVQL01',
            'ten_nhan_vien'=> 'Quản lý 1',
            'chuc_vu'      => 'Quản lý',
        ]);

        NhanVien::create([
            'tai_khoan_id' => $nv1->id,
            'ma_nhan_vien' => 'NV001',
            'ten_nhan_vien'=> 'Nhân viên bán hàng 1',
            'chuc_vu'      => 'Nhân viên bán hàng',
        ]);
    }
}
