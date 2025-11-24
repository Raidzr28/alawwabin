<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Header --}}
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-[#2C5F2D]">Manajemen Jadwal Pelajaran</h2>
        <p class="mt-1 text-sm text-gray-600">Atur jadwal pelajaran, istirahat, dan kegiatan lainnya per kelas.</p>
    </div>

    {{-- Class Selector --}}
    <div class="mb-8 bg-white p-4 rounded-xl shadow-sm border border-gray-100">
        <label for="kelas" class="block text-sm font-medium text-gray-700 mb-2">Pilih Kelas</label>
        <select wire:model.live="selectedKelasId" id="kelas" class="block w-full sm:w-1/3 px-3 py-2 bg-white border border-gray-300 rounded-lg text-gray-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-[#2C5F2D] focus:border-transparent sm:text-sm">
            @foreach($kelas as $k)
                <option value="{{ $k->id }}">{{ $k->tingkat }} - {{ $k->nama_kelas }}</option>
            @endforeach
        </select>
    </div>

    @if($selectedKelasId)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Left Column: Schedule List --}}
            <div class="lg:col-span-2 space-y-6">
                {{-- Day Tabs --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="flex overflow-x-auto">
                        @foreach($days as $day)
                            <button wire:click="setDay('{{ $day }}')"
                                class="flex-1 py-4 px-6 text-sm font-medium text-center whitespace-nowrap transition-colors border-b-2 {{ $selectedDay === $day ? 'border-[#2C5F2D] text-[#2C5F2D] bg-green-50' : 'border-transparent text-gray-500 hover:text-gray-700 hover:bg-gray-50' }}">
                                {{ $day }}
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Schedule Items --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-bold text-gray-900">Jadwal Hari {{ $selectedDay }}</h3>
                        <span class="text-xs font-medium px-2.5 py-0.5 rounded bg-green-100 text-green-800">
                            {{ count($jadwals) }} Kegiatan
                        </span>
                    </div>

                    @if($jadwals->isEmpty())
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada jadwal</h3>
                            <p class="mt-1 text-sm text-gray-500">Silakan tambahkan kegiatan melalui form di samping.</p>
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach($jadwals as $jadwal)
                                <div class="flex items-start gap-4 p-4 rounded-lg border {{ $jadwal->jenis == 'istirahat' ? 'bg-orange-50 border-orange-200' : ($jadwal->jenis == 'upacara' ? 'bg-yellow-50 border-yellow-200' : 'bg-white border-gray-100 hover:border-green-200') }} transition-all group">
                                    {{-- Time --}}
                                    <div class="w-24 flex-shrink-0 text-center">
                                        <div class="text-sm font-bold text-gray-900">
                                            {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }}
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            s/d {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}
                                        </div>
                                    </div>

                                    {{-- Content --}}
                                    <div class="flex-1">
                                        @if($jadwal->jenis == 'mapel')
                                            <h4 class="text-base font-bold text-gray-900">{{ $jadwal->mapel->nama_mapel }}</h4>
                                            <p class="text-sm text-gray-600 flex items-center gap-1 mt-1">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                </svg>
                                                {{ $jadwal->guru->nama }}
                                            </p>
                                        @elseif($jadwal->jenis == 'istirahat')
                                            <h4 class="text-base font-bold text-orange-700">ISTIRAHAT</h4>
                                        @elseif($jadwal->jenis == 'upacara')
                                            <h4 class="text-base font-bold text-[#C8963E]">UPACARA BENDERA</h4>
                                        @else
                                            <h4 class="text-base font-bold text-gray-900">{{ $jadwal->keterangan ?? 'Kegiatan Lainnya' }}</h4>
                                        @endif
                                    </div>

                                    {{-- Actions --}}
                                    <div class="flex items-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <button wire:click="edit({{ $jadwal->id }})" class="p-1 text-blue-600 hover:bg-blue-50 rounded">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                        <button wire:click="delete({{ $jadwal->id }})" wire:confirm="Yakin ingin menghapus jadwal ini?" class="p-1 text-red-600 hover:bg-red-50 rounded">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            {{-- Right Column: Form --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 sticky top-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-6">
                        {{ $isEditing ? 'Edit Kegiatan' : 'Tambah Kegiatan' }}
                    </h3>

                    @if (session()->has('message'))
                        <div class="mb-4 p-3 rounded bg-green-50 text-green-700 text-sm">
                            {{ session('message') }}
                        </div>
                    @endif

                    <form wire:submit="save" class="space-y-4">
                        {{-- Jenis Kegiatan --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Kegiatan</label>
                            <div class="grid grid-cols-2 gap-3">
                                {{-- Pelajaran --}}
                                <label class="block cursor-pointer group">
                                    <input type="radio" wire:model.live="jenis" value="mapel" class="peer sr-only">
                                    <div class="px-3 py-2.5 text-sm font-semibold rounded-lg border text-center transition-all
                                        peer-checked:bg-[#2C5F2D] peer-checked:text-white peer-checked:border-[#2C5F2D]
                                        group-hover:ring-2 group-hover:ring-[#2C5F2D] group-hover:ring-opacity-50
                                        bg-white text-gray-700 border-gray-300">
                                        Pelajaran
                                    </div>
                                </label>

                                {{-- Istirahat --}}
                                <label class="block cursor-pointer group">
                                    <input type="radio" wire:model.live="jenis" value="istirahat" class="peer sr-only">
                                    <div class="px-3 py-2.5 text-sm font-semibold rounded-lg border text-center transition-all
                                        peer-checked:bg-orange-500 peer-checked:text-white peer-checked:border-orange-500
                                        group-hover:ring-2 group-hover:ring-orange-500 group-hover:ring-opacity-50
                                        bg-white text-gray-700 border-gray-300">
                                        Istirahat
                                    </div>
                                </label>

                                {{-- Upacara --}}
                                <label class="block cursor-pointer group">
                                    <input type="radio" wire:model.live="jenis" value="upacara" class="peer sr-only">
                                    <div class="px-3 py-2.5 text-sm font-semibold rounded-lg border text-center transition-all
                                        peer-checked:bg-[#C8963E] peer-checked:text-white peer-checked:border-[#C8963E]
                                        group-hover:ring-2 group-hover:ring-[#C8963E] group-hover:ring-opacity-50
                                        bg-white text-gray-700 border-gray-300">
                                        Upacara
                                    </div>
                                </label>

                                {{-- Lainnya --}}
                                <label class="block cursor-pointer group">
                                    <input type="radio" wire:model.live="jenis" value="lainnya" class="peer sr-only">
                                    <div class="px-3 py-2.5 text-sm font-semibold rounded-lg border text-center transition-all
                                        peer-checked:bg-gray-600 peer-checked:text-white peer-checked:border-gray-600
                                        group-hover:ring-2 group-hover:ring-gray-600 group-hover:ring-opacity-50
                                        bg-white text-gray-700 border-gray-300">
                                        Lainnya
                                    </div>
                                </label>
                            </div>
                        </div>

                        {{-- Waktu --}}
                        <div class="space-y-4">
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label class="block text-sm font-medium text-gray-700">Jam Mulai</label>
                                    <button type="button" wire:click="setJamMulaiFromLast" class="text-xs text-[#2C5F2D] hover:text-[#C8963E] font-medium">
                                        Lanjut dari kegiatan terakhir
                                    </button>
                                </div>
                                <input type="time" wire:model.live="jam_mulai" class="block w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-gray-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-[#2C5F2D] focus:border-transparent sm:text-sm">
                                @error('jam_mulai') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Durasi (menit)</label>
                                <div class="flex gap-2">
                                    <input type="number" wire:model.live="durasi_menit" min="1" placeholder="45" class="block w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-gray-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-[#2C5F2D] focus:border-transparent sm:text-sm">
                                    <div class="flex gap-1">
                                        <button type="button" wire:click="$set('durasi_menit', 30)" class="px-2 py-1 text-xs bg-gray-100 hover:bg-gray-200 rounded">30</button>
                                        <button type="button" wire:click="$set('durasi_menit', 45)" class="px-2 py-1 text-xs bg-gray-100 hover:bg-gray-200 rounded">45</button>
                                        <button type="button" wire:click="$set('durasi_menit', 90)" class="px-2 py-1 text-xs bg-gray-100 hover:bg-gray-200 rounded">90</button>
                                    </div>
                                </div>
                                @error('durasi_menit') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>

                            @if($jam_mulai && $durasi_menit)
                                <div class="p-3 bg-green-50 border border-green-200 rounded-lg">
                                    <div class="flex items-center gap-2 text-sm">
                                        <svg class="w-4 h-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span class="font-medium text-green-900">
                                            {{ \Carbon\Carbon::parse($jam_mulai)->format('H:i') }} - {{ $jam_selesai ? \Carbon\Carbon::parse($jam_selesai)->format('H:i') : '--:--' }}
                                        </span>
                                        <span class="text-green-700">({{ $durasi_menit }} menit)</span>
                                    </div>
                                </div>
                            @endif
                        </div>


                        {{-- Mapel & Guru (Only if Mapel) --}}
                        <div x-data="{ jenis: @entangle('jenis') }">
                            <div x-show="jenis === 'mapel'" x-cloak>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Mata Pelajaran</label>
                                <select wire:model="mapel_id" class="block w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-gray-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-[#2C5F2D] focus:border-transparent sm:text-sm">
                                    <option value="">-- Pilih Mapel --</option>
                                    @foreach($mapels as $mapel)
                                        <option value="{{ $mapel->id }}">{{ $mapel->nama_mapel }}</option>
                                    @endforeach
                                </select>
                                @error('mapel_id') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>

                            <div x-show="jenis === 'mapel'" x-cloak class="mt-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Guru Pengampu</label>
                                <select wire:model="guru_id" class="block w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-gray-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-[#2C5F2D] focus:border-transparent sm:text-sm">
                                    <option value="">-- Pilih Guru --</option>
                                    @foreach($gurus as $guru)
                                        <option value="{{ $guru->id }}">{{ $guru->nama }}</option>
                                    @endforeach
                                </select>
                                @error('guru_id') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                        </div>


                        {{-- Buttons --}}
                        <div class="pt-4 flex items-center gap-2">
                            <button type="submit" class="flex-1 justify-center rounded-lg bg-[#2C5F2D] px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-[#214621] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-600 transition-all">
                                {{ $isEditing ? 'Simpan Perubahan' : 'Tambah Kegiatan' }}
                            </button>
                            @if($isEditing)
                                <button type="button" wire:click="resetForm" class="px-4 py-2.5 text-sm font-semibold text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                                    Batal
                                </button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-12 bg-white rounded-xl border border-gray-100">
            <p class="text-gray-500">Silakan pilih kelas terlebih dahulu untuk mengatur jadwal.</p>
        </div>
    @endif
</div>
