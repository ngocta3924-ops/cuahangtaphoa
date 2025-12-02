<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Kho;

class KhoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Kho::create([
            'ten_kho' => 'Kho chính',
            'dia_chi' => 'Cửa hàng Tạp hóa - TP.HCM',
        ]);
    }
}
