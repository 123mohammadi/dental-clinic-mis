<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TreatmentType;

class TreatmentTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['name' => 'عمومي چک اپ', 'cost' => 500],
            ['name' => 'د غاښونو پاکول (Cleaning)', 'cost' => 1000],
            ['name' => 'د غاښ ډکول (Filling)', 'cost' => 1500],
            ['name' => 'د غاښ ایستل (Extraction)', 'cost' => 2000],
            ['name' => 'روټ کینال (Root Canal)', 'cost' => 5000],
            ['name' => 'برېسز (Braces)', 'cost' => 20000],
            ['name' => 'وایټنینګ (Teeth Whitening)', 'cost' => 3000],
            ['name' => 'کراؤن (Crown)', 'cost' => 8000],
            ['name' => 'ایمپلانټ (Implant)', 'cost' => 15000],
            ['name' => 'نوی ټریټمنټ (New Treatment)', 'cost' => 0],
        ];

        foreach ($types as $type) {
            TreatmentType::updateOrCreate(
                ['name' => $type['name']],
                $type
            );
        }
    }
}