@extends('layouts.app')

@section('title', 'Riwayat Agenda | SIAP Al-Awwabin')

@section('content')
<div class="max-w-6xl mx-auto">

    {{-- Header --}}
    <div class="sm:flex sm:items-center sm:justify-between mb-8">
        <div>
            <div class="flex items-center gap-3 mb-1">
                <a href="{{ route('agenda.index') }}" class="text-gray-400 hover:text-[#2C5F2D] transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5">
                        <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd" />
                    </svg>
                </a>
                <h2 class="text-2xl font-bold tracking-tight text-[#2C5F2D]">Riwayat Agenda Mengajar</h2>
            </div>
            <p class="ml-8 text-sm text-gray-600">
                Menampilkan riwayat untuk: <strong class="text-gray-800">{{ $jadwal->mapel->nama_mapel }}</strong> (Kelas: {{ $jadwal->kelas->tingkat }} - {{ $jadwal->kelas->nama_kelas }})
            </p>
            @hasrole('admin')
                <p class="ml-8 mt-1 text-sm text-[#C8963E] font-medium">
                    Guru: {{ $jadwal->guru->nama ?? 'N/A' }}
                </p>
            @endhasrole
        </div>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="bg-[#F0E6D2] px-6 py-4 border-b border-gray-100">
            <h3 class="text-lg font-bold text-[#2C5F2D]">Daftar Pertemuan</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="py-3.5 pl-6 pr-3 text-left text-sm font-semibold text-gray-900 uppercase tracking-wider">Tanggal</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 uppercase tracking-wider">Materi Diajarkan</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 uppercase tracking-wider">Absensi</th>
                        @can('manage agenda')
                            <th scope="col" class="relative py-3.5 pl-3 pr-6 text-right text-sm font-semibold text-gray-900 uppercase tracking-wider">Aksi</th>
                        @endcan
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse($agendas as $agenda)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="py-4 pl-6 pr-3 text-sm font-medium text-gray-900 whitespace-nowrap">
                                {{ $agenda->tanggal->translatedFormat('d M Y') }}
                            </td>
                            <td class="px-3 py-4 text-sm text-gray-700">
                                <div class="prose prose-sm max-w-none">
                                    {!! nl2br(e($agenda->materi_diajarkan)) !!}
                                </div>
                            </td>
                            <td class="px-3 py-4 text-sm">
                                @php
                                    $counts = collect($agenda->absensi_siswa)->countBy();
                                @endphp
                                <div class="flex flex-col gap-1 text-xs">
                                    <span class="font-medium text-green-600">Hadir: {{ $counts['hadir'] ?? 0 }}</span>
                                    <span class="font-medium text-yellow-600">Izin: {{ $counts['izin'] ?? 0 }}</span>
                                    <span class="font-medium text-orange-600">Sakit: {{ $counts['sakit'] ?? 0 }}</span>
                                    <span class="font-medium text-red-600">Alfa: {{ $counts['alfa'] ?? 0 }}</span>
                                </div>

                                {{-- Tombol Lihat Detail --}}
                                <div class="mt-2">
                                    <button @click="$dispatch('open-attendance-modal', { agendaId: {{ $agenda->id }}, absensi: {{ json_encode($agenda->absensi_siswa) }} })" 
                                        class="text-xs text-[#2C5F2D] hover:text-[#C8963E] font-medium underline focus:outline-none">
                                        Lihat Detail Absensi
                                    </button>
                                </div>

                                {{-- Detail Siswa Tidak Hadir (Tetap ditampilkan untuk quick view) --}}
                                @php
                                    $absentIds = array_keys(array_filter($agenda->absensi_siswa ?? [], fn($s) => $s !== 'hadir'));
                                @endphp
                                @if(!empty($absentIds))
                                    <div class="mt-3 pt-2 border-t border-gray-100">
                                        <p class="text-[10px] font-bold text-gray-500 uppercase mb-1">Tidak Hadir:</p>
                                        <ul class="text-xs text-gray-600 space-y-0.5">
                                            @foreach(\App\Models\Siswa::whereIn('id', $absentIds)->pluck('nama', 'id') as $id => $nama)
                                                @php $status = $agenda->absensi_siswa[$id]; @endphp
                                                <li class="flex items-center gap-1">
                                                    <span class="w-1.5 h-1.5 rounded-full 
                                                        {{ $status == 'sakit' ? 'bg-orange-400' : ($status == 'izin' ? 'bg-yellow-400' : 'bg-red-400') }}">
                                                    </span>
                                                    <span>{{ $nama }} ({{ ucfirst($status) }})</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </td>
                            @can('manage agenda')
                                <td class="px-3 py-4 whitespace-nowrap text-right text-sm font-medium pr-6">
                                    <div class="flex items-center justify-end gap-4">
                                        <a href="{{ route('agenda.edit', $agenda->id) }}" class="text-[#2C5F2D] hover:text-[#214621] font-medium transition-colors">
                                            Edit
                                        </a>
                                        <form action="{{ route('agenda.destroy', $agenda->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus agenda pertemuan ini?');"
                                            class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 font-medium transition-colors">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            @endcan
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center">
                                <div class="mx-auto h-12 w-12 text-gray-300 mb-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-full h-full">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" />
                                    </svg>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-900">Belum ada riwayat</h3>
                                <p class="mt-1 text-sm text-gray-500">Belum ada riwayat agenda mengajar untuk jadwal ini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($agendas->hasPages())
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $agendas->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

{{-- Modal Detail Absensi --}}
<div x-data="{ 
        open: false, 
        agendaId: null, 
        absensi: {},
        students: {{ json_encode($allStudents->map(fn($s) => ['id' => $s->id, 'nama' => $s->nama])) }}
    }"
    @open-attendance-modal.window="
        open = true; 
        agendaId = $event.detail.agendaId; 
        absensi = $event.detail.absensi;
    "
    class="relative z-50" 
    aria-labelledby="modal-title" 
    role="dialog" 
    aria-modal="true"
    x-show="open"
    x-cloak>
    
    <div x-show="open" 
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>

    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <div x-show="open" 
                @click.away="open = false"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
                
                <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left w-full">
                            <h3 class="text-base font-semibold leading-6 text-gray-900" id="modal-title">Detail Absensi Siswa</h3>
                            <div class="mt-4 max-h-[60vh] overflow-y-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50 sticky top-0">
                                        <tr>
                                            <th scope="col" class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Siswa</th>
                                            <th scope="col" class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        <template x-for="student in students" :key="student.id">
                                            <tr>
                                                <td class="px-3 py-2 whitespace-nowrap text-sm text-gray-900" x-text="student.nama"></td>
                                                <td class="px-3 py-2 whitespace-nowrap text-sm">
                                                    <span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium ring-1 ring-inset"
                                                        :class="{
                                                            'bg-green-50 text-green-700 ring-green-600/20': absensi[student.id] === 'hadir',
                                                            'bg-yellow-50 text-yellow-800 ring-yellow-600/20': absensi[student.id] === 'izin',
                                                            'bg-orange-50 text-orange-700 ring-orange-600/20': absensi[student.id] === 'sakit',
                                                            'bg-red-50 text-red-700 ring-red-600/20': absensi[student.id] === 'alfa',
                                                            'bg-gray-50 text-gray-600 ring-gray-500/10': !absensi[student.id]
                                                        }"
                                                        x-text="absensi[student.id] ? absensi[student.id].charAt(0).toUpperCase() + absensi[student.id].slice(1) : '-'">
                                                    </span>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                    <button type="button" @click="open = false" class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>
