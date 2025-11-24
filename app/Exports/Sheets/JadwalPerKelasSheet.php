<?php

namespace App\Exports\Sheets;

use App\Models\Jadwal;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class JadwalPerKelasSheet implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithTitle
{
    protected $kelasId;
    protected $kelasName;

    public function __construct($kelasId, $kelasName)
    {
        $this->kelasId = $kelasId;
        $this->kelasName = $kelasName;
    }

    public function collection()
    {
        return Jadwal::with(['mapel', 'guru'])
            ->where('kelas_id', $this->kelasId)
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
            ->orderBy('jam_mulai')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Hari',
            'Waktu',
            'Jenis',
            'Mata Pelajaran',
            'Guru Pengampu',
        ];
    }

    public function map($jadwal): array
    {
        $waktu = \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') . ' - ' . 
                 \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i');

        // Determine what to show based on jenis
        if ($jadwal->jenis === 'mapel') {
            $jenis = 'Pelajaran';
            $mapel = $jadwal->mapel?->nama_mapel ?? '-';
            $guru = $jadwal->guru?->nama ?? '-';
        } elseif ($jadwal->jenis === 'upacara') {
            $jenis = 'Upacara';
            $mapel = 'UPACARA BENDERA';
            $guru = '-';
        } elseif ($jadwal->jenis === 'istirahat') {
            $jenis = 'Istirahat';
            $mapel = 'ISTIRAHAT';
            $guru = '-';
        } else {
            $jenis = 'Lainnya';
            $mapel = strtoupper($jadwal->keterangan ?? 'KEGIATAN LAINNYA');
            $guru = '-';
        }

        return [
            $jadwal->hari,
            $waktu,
            $jenis,
            $mapel,
            $guru,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 12]],
        ];
    }

    public function title(): string
    {
        // Sanitize sheet name (max 31 chars, no special chars)
        $title = substr($this->kelasName, 0, 31);
        $title = str_replace(['/', '\\', '?', '*', '[', ']'], '-', $title);
        return $title;
    }
}
