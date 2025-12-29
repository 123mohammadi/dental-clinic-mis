<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Patient;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class GenerateQrCodesSeeder extends Seeder
{
    public function run(): void
    {
        Patient::whereNotNull('patient_id')->each(function ($patient) {
            $qrCodePath = 'qrcodes/' . $patient->patient_id . '.svg';
            QrCode::format('svg')->size(200)->generate($patient->patient_id, storage_path('app/public/' . $qrCodePath));
            $patient->update(['qr_code' => $qrCodePath]);
        });
    }
}