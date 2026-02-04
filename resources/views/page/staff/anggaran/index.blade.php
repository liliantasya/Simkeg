@extends('layouts.app')

@section('title', 'Manajemen Anggaran')
@section('subtitle', 'Daftar pengajuan anggaran kegiatan Anda')

@section('content')
    <div class="bg-white rounded-xl shadow-card overflow-hidden">
        <div
            class="p-6 border-b border-gray-100 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Daftar Pengajuan Anggaran</h2>
                <p class="text-sm text-gray-500 mt-1">Total {{ $anggarans->total() }} pengajuan tersedia</p>
            </div>
            <a href="{{ route('staff.anggaran.create') }}"
                class="btn px-4 py-2 rounded-lg border-2 border-maroon-soft text-maroon-soft hover:bg-maroon-soft hover:text-white flex items-center gap-2 transition-all font-bold text-sm">
                <i class="fas fa-plus-circle"></i>
                Buat Pengajuan Baru
            </a>
        </div>

        <div class="px-6 py-4 bg-gray-50 border-b border-gray-100">
            <form action="{{ route('staff.anggaran.index') }}" method="GET" class="flex flex-col md:flex-row gap-4">
                <div class="flex-1 relative">
                    <input type="text" name="search" value="{{ request('search') }}"
                        class="w-full pl-10 pr-4 py-2 rounded-lg border-gray-300 focus:border-maroon-soft focus:ring focus:ring-maroon-soft focus:ring-opacity-50"
                        placeholder="Cari kegiatan, sumber dana, atau keterangan...">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                </div>
                <div class="w-full md:w-48">
                    <select name="status" onchange="this.form.submit()"
                        class="w-full rounded-lg border-gray-300 focus:border-maroon-soft focus:ring focus:ring-maroon-soft focus:ring-opacity-50">
                        <option value="">Semua Status</option>
                        <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>
                @if(request('search') || request('status'))
                    <a href="{{ route('staff.anggaran.index') }}"
                        class="btn px-4 py-2 bg-gray-200 text-gray-600 rounded-lg hover:bg-gray-300 transition-all flex items-center justify-center">
                        <i class="fas fa-times mr-2"></i> Reset
                    </a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-black text-slate-500 uppercase tracking-widest">Kegiatan
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-black text-slate-500 uppercase tracking-widest">Jumlah
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-black text-slate-500 uppercase tracking-widest">Sumber
                            Dana</th>
                        <th class="px-6 py-4 text-left text-xs font-black text-slate-500 uppercase tracking-widest">Status
                        </th>
                        <th class="px-6 py-4 text-right text-xs font-black text-slate-500 uppercase tracking-widest">Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($anggarans as $item)
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            <td class="px-6 py-4">
                                <span
                                    class="text-sm font-bold text-slate-700 block truncate max-w-xs">{{ $item->kegiatan->judul ?? 'N/A' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-xs font-bold text-slate-700">Rp
                                    {{ number_format($item->jumlah, 0, ',', '.') }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-xs text-slate-600 font-medium">{{ $item->sumber_dana }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wider
                                            @if ($item->status == 'disetujui') bg-emerald-100 text-emerald-700
                                            @else bg-amber-100 text-amber-700 @endif inline-flex items-center gap-1.5">
                                    <i class="fas {{ $item->status == 'disetujui' ? 'fa-check-circle' : 'fa-clock' }}"></i>
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('staff.anggaran.show', $item->id) }}"
                                        class="p-2 text-slate-400 hover:text-maroon-soft hover:bg-maroon-soft/5 rounded-lg transition-all"
                                        title="Detail">
                                        <i class="fas fa-eye text-xs"></i>
                                    </a>

                                    @if ($item->status == 'pending')
                                        <a href="{{ route('staff.anggaran.edit', $item->id) }}"
                                            class="p-2 text-slate-400 hover:text-amber-500 hover:bg-amber-50 rounded-lg transition-all"
                                            title="Edit">
                                            <i class="fas fa-edit text-xs"></i>
                                        </a>
                                        <form action="{{ route('staff.anggaran.destroy', $item->id) }}" method="POST" class="inline"
                                            onsubmit="return confirm('Batalkan pengajuan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-all"
                                                title="Hapus">
                                                <i class="fas fa-trash-alt text-xs"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span class="p-2 text-slate-300 cursor-not-allowed" title="Sudah Disetujui">
                                            <i class="fas fa-lock text-xs"></i>
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-8 py-12 text-center text-slate-500">
                                <div class="flex flex-col items-center">
                                    <i class="fas fa-money-bill-wave text-4xl text-slate-200 mb-3"></i>
                                    <p class="font-bold">Belum ada pengajuan anggaran.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($anggarans->hasPages())
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
                {{ $anggarans->links() }}
            </div>
        @endif
    </div>
@endsection