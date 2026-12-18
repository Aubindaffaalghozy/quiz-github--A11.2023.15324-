<x-layouts.app title="Riwayat Pendaftaran Poli">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-slate-800">
            Riwayat Pendaftaran Poli
        </h2>

        <a href="{{ route('pasien.daftar') }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary hover:bg-primary/90 text-white text-sm font-semibold rounded-xl transition">
            <i class="fas fa-plus text-xs"></i>
            Daftar Poli Baru
        </a>
    </div>

    {{-- Card Tabel --}}
    <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200">
        <div class="card-body p-0">
            <div class="overflow-x-auto">
                <table class="table w-full">
                    <thead class="bg-slate-50 text-slate-500 uppercase text-xs tracking-wider">
                        <tr>
                            <th class="px-6 py-4">No</th>
                            <th class="px-6 py-4">Nama Poli</th>
                            <th class="px-6 py-4">Nama Dokter</th>
                            <th class="px-6 py-4">Jadwal</th>
                            <th class="px-6 py-4">No. Antrian</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="text-sm text-slate-700">
                        @forelse($riwayats as $index => $item)
                            @php
                                $sudahDiperiksa = $item->periksas->isNotEmpty();
                            @endphp
                            <tr class="border-t border-slate-100 hover:bg-slate-50 transition">
                                <td class="px-6 py-4">{{ $index + 1 }}</td>

                                <td class="px-6 py-4 font-semibold text-slate-800">
                                    {{ optional(optional(optional($item->jadwalPeriksa)->dokter)->poli)->nama_poli ?? '-' }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ optional(optional($item->jadwalPeriksa)->dokter)->nama ?? '-' }}
                                </td>

                                <td class="px-6 py-4">
                                    <div class="font-medium text-slate-800">
                                        {{ optional($item->jadwalPeriksa)->hari ?? '-' }},
                                        {{ optional($item->jadwalPeriksa)->jam_mulai ?? '' }} - {{ optional($item->jadwalPeriksa)->jam_selesai ?? '' }}
                                    </div>
                                    <div class="text-xs text-slate-400">
                                        Didaftar: {{ $item->created_at->format('d/m/Y H:i') }}
                                    </div>
                                </td>

                                <td class="px-6 py-4 font-bold text-slate-800">
                                    {{ $item->no_antrian }}
                                </td>

                                <td class="px-6 py-4">
                                    @if($sudahDiperiksa)
                                        <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                                            Sudah Diperiksa
                                        </span>
                                    @else
                                        <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full bg-amber-100 text-amber-700">
                                            Belum Diperiksa
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 text-right">
                                    @if($sudahDiperiksa)
                                        <a href="{{ route('pasien.riwayat.detail', $item->id) }}"
                                           class="inline-flex items-center gap-1 px-4 py-2 bg-primary hover:bg-primary/90 text-white text-xs font-semibold rounded-lg transition">
                                            <i class="fas fa-eye text-xs"></i>
                                            Detail
                                        </a>
                                    @else
                                        <span class="text-xs text-slate-400">Menunggu</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-slate-400">
                                    Belum ada riwayat pendaftaran poli.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</x-layouts.app>