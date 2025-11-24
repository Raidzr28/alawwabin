<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Header --}}
    <div class="sm:flex sm:items-center sm:justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold text-[#2C5F2D]">Jadwal Pelajaran</h2>
            <p class="mt-1 text-sm text-gray-600">Lihat jadwal pelajaran per kelas dan hari.</p>
        </div>
        @can('manage jadwal')
            <div class="mt-4 sm:mt-0 flex gap-3">
                <a href="{{ route('jadwal.export') }}"
                    class="inline-flex items-center rounded-lg bg-white border border-gray-300 px-4 py-2.5 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-50 transition-all">
                    <svg class="-ml-0.5 mr-1.5 h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M4.5 2A2.5 2.5 0 002 4.5v11a2.5 2.5 0 002.5 2.5h11a2.5 2.5 0 002.5-2.5v-11A2.5 2.5 0 0015.5 2h-11zm1 2.5a1 1 0 00-1 1v11a1 1 0 001 1h11a1 1 0 001-1v-11a1 1 0 00-1-1h-11zM9 5.5a.75.75 0 01.75.75v5.69l1.72-1.72a.75.75 0 111.06 1.06l-3 3a.75.75 0 01-1.06 0l-3-3a.75.75 0 111.06-1.06l1.72 1.72V6.25A.75.75 0 019 5.5z" clip-rule="evenodd" />
                    </svg>
                    Export Excel
                </a>
                <a href="{{ route('jadwal.create') }}"
                    class="inline-flex items-center rounded-lg bg-[#2C5F2D] px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-[#214621] transition-all">
                    + Kelola Jadwal
                </a>
            </div>
        @endcan
    </div>

    {{-- Class Selector --}}
    <div class="mb-8 bg-white p-4 rounded-xl shadow-sm border border-gray-100">
        <label for="kelas" class="block text-sm font-medium text-gray-700 mb-2">Pilih Kelas</label>
        <select wire:model.live="selectedKelasId" id="kelas" class="block w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-gray-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-[#2C5F2D] focus:border-transparent sm:text-sm">
            <option value="">-- Pilih Kelas --</option>
            @foreach($kelas as $k)
                <option value="{{ $k->id }}">{{ $k->tingkat }} - {{ $k->nama_kelas }}</option>
            @endforeach
        </select>
    </div>

    @if($selectedKelasId)
        {{-- Day Tabs --}}
        <div class="mb-6">
            <div class="border-b border-gray-200">
                <nav class="-mb-px flex space-x-4 overflow-x-auto" aria-label="Tabs">
                    @foreach($days as $day)
                        <button wire:click="setDay('{{ $day }}')" type="button"
                            class="whitespace-nowrap py-4 px-3 border-b-2 font-medium text-sm transition-colors
                            {{ $selectedDay === $day ? 'border-[#2C5F2D] text-[#2C5F2D]' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                            {{ $day }}
                        </button>
                    @endforeach
                </nav>
            </div>
        </div>

        {{-- Schedule List --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="bg-[#F0E6D2] px-6 py-4 border-b border-gray-100">
                <h3 class="text-lg font-bold text-[#2C5F2D]">Jadwal Hari {{ $selectedDay }}</h3>
            </div>

            @if($jadwals->isEmpty())
                <div class="p-12 text-center">
                    <div class="mx-auto h-12 w-12 text-gray-300 mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-full h-full">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Belum ada jadwal</h3>
                    <p class="mt-1 text-sm text-gray-500">Belum ada jadwal untuk hari {{ $selectedDay }}.</p>
                </div>
            @else
                <div class="divide-y divide-gray-200">
                    @foreach($jadwals as $jadwal)
                        <div class="flex items-start gap-4 p-4 hover:bg-gray-50 transition-colors
                            {{ $jadwal->jenis == 'istirahat' ? 'bg-orange-50' : ($jadwal->jenis == 'upacara' ? 'bg-yellow-50' : '') }}">
                            
                            {{-- Time --}}
                            <div class="w-24 flex-shrink-0 text-center">
                                <div class="text-sm font-bold text-gray-900">
                                    {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }}
                                </div>
                                <div class="text-xs text-gray-500">-</div>
                                <div class="text-sm font-bold text-gray-900">
                                    {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}
                                </div>
                            </div>

                            {{-- Content --}}
                            <div class="flex-1 min-w-0">
                                @if($jadwal->jenis === 'mapel')
                                    <h4 class="text-base font-bold text-gray-900">{{ $jadwal->mapel?->nama_mapel ?? '-' }}</h4>
                                    <p class="text-sm text-gray-600 mt-1">{{ $jadwal->guru?->nama ?? '-' }}</p>
                                @elseif($jadwal->jenis === 'istirahat')
                                    <h4 class="text-base font-bold text-orange-700">ISTIRAHAT</h4>
                                @elseif($jadwal->jenis === 'upacara')
                                    <h4 class="text-base font-bold text-[#C8963E]">UPACARA BENDERA</h4>
                                @else
                                    <h4 class="text-base font-bold text-gray-900">{{ $jadwal->keterangan ?? 'Kegiatan Lainnya' }}</h4>
                                @endif
                            </div>

                            {{-- Actions --}}
                            @can('manage jadwal')
                                <div class="flex-shrink-0 flex items-center gap-3">
                                    <a href="{{ route('jadwal.edit', $jadwal->id) }}" 
                                        class="text-[#2C5F2D] hover:text-[#214621] font-medium text-sm transition-colors">
                                        Edit
                                    </a>
                                    <form action="{{ route('jadwal.destroy', $jadwal->id) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Yakin ingin menghapus jadwal ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 font-medium text-sm transition-colors">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            @endcan
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @else
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
            <div class="mx-auto h-12 w-12 text-gray-300 mb-3">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-full h-full">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5" />
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900">Pilih Kelas</h3>
            <p class="mt-1 text-sm text-gray-500">Silakan pilih kelas untuk melihat jadwal.</p>
        </div>
    @endif
</div>
