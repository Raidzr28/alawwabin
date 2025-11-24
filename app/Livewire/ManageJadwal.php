<?php

namespace App\Livewire;

use App\Models\Guru;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Mapel;
use Livewire\Component;

class ManageJadwal extends Component
{
    public $selectedKelasId;
    public $selectedDay = 'Senin';
    public $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

    // Form properties
    public $jenis = 'mapel'; // mapel, istirahat, upacara, lainnya
    public $jam_mulai;
    public $jam_selesai;
    public $durasi_menit; // Durasi dalam menit
    public $mapel_id;
    public $guru_id;
    public $keterangan; // Untuk 'lainnya' atau catatan tambahan

    public $isEditing = false;
    public $editId = null;

    protected $rules = [
        'selectedKelasId' => 'required',
        'selectedDay' => 'required',
        'jenis' => 'required',
        'jam_mulai' => 'required',
        'durasi_menit' => 'required|numeric|min:1',
        'mapel_id' => 'required_if:jenis,mapel',
        'guru_id' => 'required_if:jenis,mapel',
    ];

    public function mount()
    {
        // Default select first class if available
        $firstKelas = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->first();
        if ($firstKelas) {
            $this->selectedKelasId = $firstKelas->id;
        }
    }

    // Auto-calculate jam_selesai when durasi_menit changes
    public function updatedDurasiMenit()
    {
        if ($this->jam_mulai && $this->durasi_menit) {
            $jamMulai = \Carbon\Carbon::parse($this->jam_mulai);
            $jamSelesai = $jamMulai->copy()->addMinutes($this->durasi_menit);
            $this->jam_selesai = $jamSelesai->format('H:i');
        }
    }

    // Auto-calculate jam_selesai when jam_mulai changes
    public function updatedJamMulai()
    {
        if ($this->jam_mulai && $this->durasi_menit) {
            $jamMulai = \Carbon\Carbon::parse($this->jam_mulai);
            $jamSelesai = $jamMulai->copy()->addMinutes($this->durasi_menit);
            $this->jam_selesai = $jamSelesai->format('H:i');
        }
    }

    // Set jam_mulai to last activity's end time
    public function setJamMulaiFromLast()
    {
        if ($this->selectedKelasId && $this->selectedDay) {
            $lastJadwal = Jadwal::where('kelas_id', $this->selectedKelasId)
                ->where('hari', $this->selectedDay)
                ->orderBy('jam_selesai', 'desc')
                ->first();

            if ($lastJadwal) {
                $this->jam_mulai = $lastJadwal->jam_selesai;
                $this->updatedJamMulai();
            }
        }
    }

    public function render()
    {
        $kelas = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();
        
        $jadwals = [];
        if ($this->selectedKelasId) {
            $jadwals = Jadwal::where('kelas_id', $this->selectedKelasId)
                ->where('hari', $this->selectedDay)
                ->orderBy('jam_mulai')
                ->get();
        }

        $mapels = Mapel::orderBy('nama_mapel')->get();
        $gurus = Guru::orderBy('nama')->get();

        return view('livewire.manage-jadwal', compact('kelas', 'jadwals', 'mapels', 'gurus'));
    }

    public function setDay($day)
    {
        $this->selectedDay = $day;
        $this->resetForm();
    }

    public function save()
    {
        $this->validate();

        // Check for overlaps - allow adjacent schedules (end time = next start time)
        $overlap = Jadwal::where('kelas_id', $this->selectedKelasId)
            ->where('hari', $this->selectedDay)
            ->where('id', '!=', $this->editId)
            ->where(function ($query) {
                $query->where(function ($q) {
                    // New schedule starts during existing schedule
                    $q->where('jam_mulai', '<', $this->jam_selesai)
                      ->where('jam_selesai', '>', $this->jam_mulai);
                });
            })->exists();

        if ($overlap) {
            $this->addError('jam_mulai', 'Jadwal bentrok dengan kegiatan lain.');
            return;
        }

        $data = [
            'kelas_id' => $this->selectedKelasId,
            'hari' => $this->selectedDay,
            'jenis' => $this->jenis,
            'jam_mulai' => $this->jam_mulai,
            'jam_selesai' => $this->jam_selesai,
            'mapel_id' => $this->jenis == 'mapel' ? $this->mapel_id : null,
            'guru_id' => $this->jenis == 'mapel' ? $this->guru_id : null,
        ];

        if ($this->isEditing) {
            Jadwal::find($this->editId)->update($data);
            session()->flash('message', 'Jadwal berhasil diperbarui.');
        } else {
            Jadwal::create($data);
            session()->flash('message', 'Jadwal berhasil ditambahkan.');
        }

        $this->resetForm();
    }

    public function edit($id)
    {
        $jadwal = Jadwal::find($id);
        $this->editId = $jadwal->id;
        $this->isEditing = true;
        $this->jenis = $jadwal->jenis;
        $this->jam_mulai = $jadwal->jam_mulai;
        $this->jam_selesai = $jadwal->jam_selesai;
        $this->mapel_id = $jadwal->mapel_id;
        $this->guru_id = $jadwal->guru_id;

        // Calculate durasi_menit from existing times
        if ($jadwal->jam_mulai && $jadwal->jam_selesai) {
            $mulai = \Carbon\Carbon::parse($jadwal->jam_mulai);
            $selesai = \Carbon\Carbon::parse($jadwal->jam_selesai);
            $this->durasi_menit = $mulai->diffInMinutes($selesai);
        }
    }

    public function delete($id)
    {
        Jadwal::find($id)->delete();
        session()->flash('message', 'Jadwal berhasil dihapus.');
    }

    public function resetForm()
    {
        $this->isEditing = false;
        $this->editId = null;
        $this->jenis = 'mapel';
        $this->jam_mulai = null;
        $this->jam_selesai = null;
        $this->durasi_menit = null;
        $this->mapel_id = null;
        $this->guru_id = null;
        $this->resetValidation();
    }
}
