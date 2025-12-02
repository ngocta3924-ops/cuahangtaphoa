<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\KhuyenMai;
use Carbon\Carbon;

class KhuyenMaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        KhuyenMai::create([
            'ma_khuyen_mai'  => 'KM5',
            'ten_khuyen_mai' => 'Giảm 5% hóa đơn trên 200k',
            'muc_khuyen_mai' => 5,
            'ngay_bat_dau'   => Carbon::now()->subDays(5),
            'ngay_ket_thuc'  => Carbon::now()->addDays(30),
            'dang_ap_dung'   => true,
        ]);
    }
}
