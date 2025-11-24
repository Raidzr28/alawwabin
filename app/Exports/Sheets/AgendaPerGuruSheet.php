<?php

namespace App\Exports\Sheets;

use App\Models\Agenda;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AgendaPerGuruSheet implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithTitle
{
    protected $guruId;
    protected $guruName;

    public function __construct($guruId, $guruName)
    {
        $this->guruId = $guruId;
        $this->guruName = $guruName;
    }

    public function collection()
    {
        return Agenda::with(['jadwal.kelas', 'jadwal.mapel', 'jadwal.guru'])
            ->whereHas('jadwal', function ($query) {
                $query->where('guru_id', $this->guruId);
            })
            ->orderBy('tanggal', 'desc')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Waktu',
            'Kelas',
            'Mata Pelajaran',
            'Guru',
            'Materi',
            'Absensi (H/S/I/A)',
            'Siswa Tidak Hadir',
        ];
    }

    public function map($agenda): array
    {
        $jadwal = $agenda->jadwal;
        $absensi = collect($agenda->absensi_siswa)->countBy();

        $waktu = '-';
        if ($jadwal) {
            $mulai = \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i');
            $selesai = \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i');
            $waktu = "$mulai - $selesai";
        }

        // Ambil data siswa yang tidak hadir
        $tidakHadir = [];
        $absensiSiswa = $agenda->absensi_siswa ?? [];
        
        // Filter ID siswa yang statusnya bukan 'hadir'
        $absentIds = array_keys(array_filter($absensiSiswa, fn($status) => $status !== 'hadir'));
        
        if (!empty($absentIds)) {
            // Ambil nama siswa dari database
            $students = \App\Models\Siswa::whereIn('id', $absentIds)->pluck('nama', 'id');
            
            foreach ($absentIds as $id) {
                if (isset($students[$id])) {
                    $status = ucfirst($absensiSiswa[$id]);
                    $tidakHadir[] = "{$students[$id]} ({$status})";
                }
            }
        }

        return [
            $agenda->tanggal->format('d-m-Y'),
            $waktu,
            $jadwal && $jadwal->kelas ? $jadwal->kelas->nama_kelas : '-',
            $jadwal && $jadwal->mapel ? $jadwal->mapel->nama_mapel : '-',
            $jadwal && $jadwal->guru ? $jadwal->guru->nama : '-',
            $agenda->materi_diajarkan,
            "H: " . ($absensi['hadir'] ?? 0) . ", S: " . ($absensi['sakit'] ?? 0) . ", I: " . ($absensi['izin'] ?? 0) . ", A: " . ($absensi['alfa'] ?? 0),
            implode(', ', $tidakHadir),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

    public function title(): string
    {
        // Excel sheet name limit is 31 chars
        return substr($this->guruName, 0, 30);
    }
}
