<?php

namespace Database\Seeders;

use App\Models\MasterForm;
use Illuminate\Database\Seeder;

class MasterFormKomplainSeeder extends Seeder
{
    public function run(): void
    {
        $forms = [
            'Komplain Vendor (Medis)',
            'Komplain Vendor (Umum)',
            'Komplain Vendor (Umum Proyek)',
        ];

        foreach ($forms as $nama) {
            MasterForm::firstOrCreate(
                ['Nama' => $nama],
                [
                    'Parameter' => null,
                    'UserCreate' => 'Administrator',
                ]
            );
        }
    }
}
