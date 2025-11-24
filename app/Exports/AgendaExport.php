<?php

namespace App\Exports;

use App\Models\Guru;
use App\Exports\Sheets\AgendaPerGuruSheet;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class AgendaExport implements WithMultipleSheets
{
    public function sheets(): array
    {
        $sheets = [];

        // Ambil semua guru yang memiliki setidaknya satu agenda
        $gurus = Guru::whereHas('jadwals.agendas')->get();

        foreach ($gurus as $guru) {
            $sheets[] = new AgendaPerGuruSheet($guru->id, $guru->nama);
        }

        return $sheets;
    }
}
