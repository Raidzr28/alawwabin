<?php

namespace App\Livewire;

use App\Models\Jadwal;
use App\Models\Kelas;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class ViewJadwal extends Component
{
    public $selectedKelasId;
    public $selectedDay = 'Senin';
    public $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

    public function mount()
    {
        // Default select first class if available
        $user = Auth::user();
        
        if ($user->hasRole('admin')) {
            $firstKelas = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->first();
        } else {
            // For non-admin, get first class they teach
            $firstKelas = Kelas::whereHas('jadwals', function($q) use ($user) {
                $q->where('guru_id', $user->guru_id);
            })->orderBy('tingkat')->orderBy('nama_kelas')->first();
        }
        
        if ($firstKelas) {
            $this->selectedKelasId = $firstKelas->id;
        }
    }

    public function setDay($day)
    {
        $this->selectedDay = $day;
    }

    public function render()
    {
        $user = Auth::user();
        
        // Get classes based on role
        if ($user->hasRole('admin')) {
            $kelas = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();
        } else {
            // For non-admin, only show classes they teach
            $kelas = Kelas::whereHas('jadwals', function($q) use ($user) {
                $q->where('guru_id', $user->guru_id);
            })->orderBy('tingkat')->orderBy('nama_kelas')->get();
        }
        
        $jadwals = [];
        if ($this->selectedKelasId) {
            $query = Jadwal::where('kelas_id', $this->selectedKelasId)
                ->where('hari', $this->selectedDay)
                ->orderBy('jam_mulai');
            
            // Filter by guru for non-admin
            if (!$user->hasRole('admin')) {
                $query->where('guru_id', $user->guru_id);
            }
            
            $jadwals = $query->get();
        }

        return view('livewire.view-jadwal', compact('kelas', 'jadwals'));
    }
}
