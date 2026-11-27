<?php

namespace Database\Seeders;

use App\Models\MasterApproval;
use App\Models\MasterForm;
use App\Models\MasterJabatan;
use App\Models\MasterPerusahaan;
use App\Models\User;
use Illuminate\Database\Seeder;

class MasterApprovalKomplainSeeder extends Seeder
{
    public function run(): void
    {
        $perusahaans = MasterPerusahaan::all();

        $userYuli = User::where('name', 'like', '%Yuli%')->value('id');
        $userRuth = User::where('name', 'like', '%Ruth%')->value('id');
        $userReno = User::where('name', 'like', '%Reno%')->value('id');
        $userIngen = User::where('name', 'like', '%Ingen%')->value('id');

        $jabatanId = fn (string $nama) => MasterJabatan::where('Nama', 'like', "%{$nama}%")->value('id');

        // 1. Komplain Vendor (Medis)
        $medisSteps = [
            ['Urutan' => 1, 'NamaJabatan' => 'Pelapor', 'JabatanId' => null, 'UserId' => null],
            ['Urutan' => 2, 'NamaJabatan' => 'Kadiv Pelapor', 'JabatanId' => $jabatanId('Kadiv'), 'UserId' => null],
            ['Urutan' => 3, 'NamaJabatan' => 'GH Pelapor', 'JabatanId' => $jabatanId('Group Head'), 'UserId' => null],
            ['Urutan' => 4, 'NamaJabatan' => 'SMI', 'JabatanId' => $jabatanId('SMI'), 'UserId' => null],
            ['Urutan' => 5, 'NamaJabatan' => 'Kadiv Jangmed', 'JabatanId' => $jabatanId('Kadiv Jangmed') ?? $jabatanId('Penunjang Medis'), 'UserId' => null],
            ['Urutan' => 6, 'NamaJabatan' => 'GH Jangmed', 'JabatanId' => $jabatanId('GH Penunjang Medis') ?? $jabatanId('GH Jangmed'), 'UserId' => null],
            ['Urutan' => 7, 'NamaJabatan' => 'CCP (Yuliazana)', 'JabatanId' => $jabatanId('CCP'), 'UserId' => $userYuli],
            ['Urutan' => 8, 'NamaJabatan' => 'GH Procurement', 'JabatanId' => $jabatanId('GH Procurement'), 'UserId' => $userIngen],
        ];

        // 2. Komplain Vendor (Umum)
        $umumSteps = [
            ['Urutan' => 1, 'NamaJabatan' => 'Pelapor', 'JabatanId' => null, 'UserId' => null],
            ['Urutan' => 2, 'NamaJabatan' => 'Kadiv Pelapor', 'JabatanId' => $jabatanId('Kadiv'), 'UserId' => null],
            ['Urutan' => 3, 'NamaJabatan' => 'GH Pelapor', 'JabatanId' => $jabatanId('Group Head'), 'UserId' => null],
            ['Urutan' => 4, 'NamaJabatan' => 'Logistik Umum', 'JabatanId' => $jabatanId('Logistik Umum'), 'UserId' => null],
            ['Urutan' => 5, 'NamaJabatan' => 'Kadiv Umum', 'JabatanId' => $jabatanId('Kadiv Umum') ?? $jabatanId('Umum'), 'UserId' => null],
            ['Urutan' => 6, 'NamaJabatan' => 'GH Umum', 'JabatanId' => $jabatanId('GH Umum') ?? $jabatanId('GH FMS'), 'UserId' => null],
            ['Urutan' => 7, 'NamaJabatan' => 'CCP (Ruth)', 'JabatanId' => $jabatanId('CCP'), 'UserId' => $userRuth],
            ['Urutan' => 8, 'NamaJabatan' => 'GH Procurement', 'JabatanId' => $jabatanId('GH Procurement'), 'UserId' => $userIngen],
        ];

        // 3. Komplain Vendor (Umum Proyek)
        $proyekSteps = [
            ['Urutan' => 1, 'NamaJabatan' => 'Pelapor', 'JabatanId' => null, 'UserId' => null],
            ['Urutan' => 2, 'NamaJabatan' => 'Kadiv Pelapor', 'JabatanId' => $jabatanId('Kadiv'), 'UserId' => null],
            ['Urutan' => 3, 'NamaJabatan' => 'GH Pelapor', 'JabatanId' => $jabatanId('Group Head'), 'UserId' => null],
            ['Urutan' => 4, 'NamaJabatan' => 'Logistik Umum', 'JabatanId' => $jabatanId('Logistik Umum'), 'UserId' => null],
            ['Urutan' => 5, 'NamaJabatan' => 'Kadiv Umum', 'JabatanId' => $jabatanId('Kadiv Umum') ?? $jabatanId('Umum'), 'UserId' => null],
            ['Urutan' => 6, 'NamaJabatan' => 'GH Umum', 'JabatanId' => $jabatanId('GH Umum') ?? $jabatanId('GH FMS'), 'UserId' => null],
            ['Urutan' => 7, 'NamaJabatan' => 'CCP (Raja Reno)', 'JabatanId' => $jabatanId('CCP'), 'UserId' => $userReno],
            ['Urutan' => 8, 'NamaJabatan' => 'GH Procurement', 'JabatanId' => $jabatanId('GH Procurement'), 'UserId' => $userIngen],
        ];

        $kodeList = $perusahaans->isNotEmpty()
            ? $perusahaans->pluck('Kode')->filter()->values()
            : collect([null]);

        $formMedisId = MasterForm::where('Nama', 'Komplain Vendor (Medis)')->value('id');
        $formUmumId = MasterForm::where('Nama', 'Komplain Vendor (Umum)')->value('id');
        $formProyekId = MasterForm::where('Nama', 'Komplain Vendor (Umum Proyek)')->value('id');

        $forms = array_filter([
            $formMedisId ? [$formMedisId, $medisSteps] : null,
            $formUmumId ? [$formUmumId, $umumSteps] : null,
            $formProyekId ? [$formProyekId, $proyekSteps] : null,
        ]);

        foreach ($kodeList as $kodePerusahaan) {
            foreach ($forms as [$jenisForm, $steps]) {
                foreach ($steps as $step) {
                    MasterApproval::updateOrCreate(
                        [
                            'KodePerusahaan' => $kodePerusahaan,
                            'JenisForm' => (string) $jenisForm,
                            'Urutan' => $step['Urutan'],
                        ],
                        [
                            'JabatanId' => $step['JabatanId'],
                            'NamaJabatan' => $step['NamaJabatan'],
                            'DepartemenId' => null,
                            'UserId' => $step['UserId'],
                            'Wajib' => 'Y',
                            'Aktif' => 'Y',
                            'UserCreate' => 'Administrator',
                        ]
                    );
                }
            }
        }
    }
}
