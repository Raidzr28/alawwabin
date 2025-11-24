<?php

namespace App\Exports;

use App\Models\Kelas;
use App\Exports\Sheets\JadwalPerKelasSheet;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class JadwalExport implements WithMultipleSheets
{
    public function sheets(): array
    {
        $sheets = [];

        // Get all classes that have schedules
        $kelasList = Kelas::whereHas('jadwals')
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        foreach ($kelasList as $kelas) {
            $kelasName = $kelas->tingkat . ' - ' . $kelas->nama_kelas;
            $sheets[] = new JadwalPerKelasSheet($kelas->id, $kelasName);
        }

        return $sheets;
    }
}
