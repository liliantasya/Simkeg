@extends('layouts.app')

@section('title', 'Detail Kegiatan: ' . $kegiatan->judul)

@section('content')
    <div class="max-w-6xl mx-auto">
        <!-- Header -->
        <div class="mb-6 flex flex-col md:flex-row justify-between items-start gap-4">
            <div>
                <div class="mb-4">
                    <a href="{{ route('staff.kegiatan.index') }}"
                        class="inline-flex items-center text-sm font-bold text-slate-500 hover:text-maroon-soft transition-all">
                        <i class="fas fa-arrow-left mr-2"></i> Kembali ke Daftar Kegiatan
                    </a>
                </div>
                <h1 class="text-2xl font-bold text-gray-800">{{ $kegiatan->judul }}</h1>
                <div class="mt-2 flex flex-wrap items-center gap-3">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                            @if($kegiatan->status == 'disetujui') bg-green-100 text-green-800
                            @elseif($kegiatan->status == 'pending') bg-yellow-100 text-yellow-800
                            @elseif($kegiatan->status == 'ditolak') bg-red-100 text-red-800
                            @else bg-blue-100 text-blue-800 @endif">
                        @if($kegiatan->status == 'disetujui')
                            <i class="fas fa-check-circle mr-1"></i>
                        @elseif($kegiatan->status == 'pending')
                            <i class="fas fa-clock mr-1"></i>
                        @elseif($kegiatan->status == 'ditolak')
                            <i class="fas fa-times-circle mr-1"></i>
                        @else
                            <i class="fas fa-spinner mr-1"></i>
                        @endif
                        {{ ucfirst($kegiatan->status) }}
                    </span>

                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                            @if($kegiatan->prioritas == 'tinggi') bg-red-100 text-red-800
                            @elseif($kegiatan->prioritas == 'sedang') bg-yellow-100 text-yellow-800
                            @else bg-green-100 text-green-800 @endif">
                        @if($kegiatan->prioritas == 'tinggi')
                            <i class="fas fa-exclamation-triangle mr-1"></i>
                        @endif
                        {{ ucfirst($kegiatan->prioritas) }}
                    </span>

                    <span class="text-gray-500 text-sm">
                        <i class="fas fa-calendar mr-1"></i>
                        {{ \Carbon\Carbon::parse($kegiatan->tanggal)->format('d M Y') }}
                    </span>

                    @if($kegiatan->waktu_mulai)
                        <span class="text-gray-500 text-sm">
                            <i class="fas fa-clock mr-1"></i>
                            {{ \Carbon\Carbon::parse($kegiatan->waktu_mulai)->format('H:i') }}
                        </span>
                    @endif
                </div>
            </div>

            <div class="flex space-x-3">
                <a href="{{ route('staff.kegiatan.edit', $kegiatan->id) }}"
                    class="btn px-4 py-2 rounded-lg bg-yellow-100 text-yellow-700 hover:bg-yellow-200 font-bold text-sm transition-all">
                    <i class="fas fa-edit mr-2"></i> Edit
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column - Details -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Basic Information Card -->
                <div class="bg-white rounded-xl shadow-card p-6">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-info-circle text-maroon-soft mr-2"></i>
                        Informasi Dasar
                    </h2>

                    <div class="space-y-6">
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 mb-2">Deskripsi</h3>
                            <p class="text-gray-800">{{ $kegiatan->deskripsi }}</p>
                        </div>

                        <div>
                            <h3 class="text-sm font-medium text-gray-500 mb-2">Lokasi</h3>
                            <div class="flex items-center text-gray-800">
                                <i class="fas fa-map-marker-alt text-gray-400 mr-2"></i>
                                {{ $kegiatan->lokasi }}
                            </div>
                        </div>
                    </div>

                    <!-- Additional Info -->
                    <div class="mt-6 pt-6 border-t border-gray-200 grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 mb-1">Dibuat</h3>
                            <p class="text-sm text-gray-800">{{ $kegiatan->created_at->format('d M Y') }}</p>
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 mb-1">Diupdate</h3>
                            <p class="text-sm text-gray-800">{{ $kegiatan->updated_at->format('d M Y') }}</p>
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 mb-1">ID Kegiatan</h3>
                            <p class="text-sm text-gray-800 font-mono">#{{ str_pad($kegiatan->id, 6, '0', STR_PAD_LEFT) }}
                            </p>
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 mb-1">Prioritas</h3>
                            <p class="text-sm text-gray-800 capitalize">{{ $kegiatan->prioritas }}</p>
                        </div>
                    </div>
                </div>

                <!-- Attachments Card -->
                @if($kegiatan->dokumentasi && $kegiatan->dokumentasi->count() > 0)
                    <div class="bg-white rounded-xl shadow-card p-6">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                            <i class="fas fa-paperclip text-maroon-soft mr-2"></i>
                            Lampiran & Dokumentasi
                        </h2>

                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            @foreach($kegiatan->dokumentasi as $dok)
                                @php
                                    $ext = strtolower(pathinfo($dok->file, PATHINFO_EXTENSION));
                                    $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                @endphp
                                <div class="border border-gray-200 rounded-lg overflow-hidden hover:shadow-md transition-shadow">
                                    <div class="h-32 bg-gray-100 flex items-center justify-center">
                                        @if($isImage)
                                            <img src="{{ asset('storage/' . $dok->file) }}" alt="{{ $dok->keterangan }}"
                                                class="h-full w-full object-cover">
                                        @else
                                            <div class="text-center">
                                                <i class="fas fa-file-pdf text-4xl text-rose-500"></i>
                                                <p class="text-xs text-gray-500 mt-1 uppercase">{{ $ext }}</p>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="p-3">
                                        <p class="text-sm font-medium text-gray-800 truncate">
                                            {{ $dok->keterangan ?? 'Tidak ada keterangan' }}</p>
                                        <div class="mt-2 flex justify-between items-center">
                                            <span class="text-xs text-gray-500">
                                                {{ \Carbon\Carbon::parse($dok->created_at)->format('d M') }}
                                            </span>
                                            <a href="{{ asset('storage/' . $dok->file) }}" target="_blank"
                                                class="text-maroon-soft hover:text-maroon-soft/80">
                                                <i class="fas fa-external-link-alt"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Anggaran Card -->
                @if($kegiatan->anggaran && $kegiatan->anggaran->count() > 0)
                    <div class="bg-white rounded-xl shadow-card p-6">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                            <i class="fas fa-money-bill-wave text-maroon-soft mr-2"></i>
                            Rincian Anggaran
                        </h2>

                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="border-b border-gray-200">
                                        <th class="text-left py-2 font-semibold text-gray-600">Item</th>
                                        <th class="text-right py-2 font-semibold text-gray-600">Jumlah</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($kegiatan->anggaran as $ang)
                                        <tr class="border-b border-gray-100">
                                            <td class="py-2 text-gray-800">{{ $ang->item }}</td>
                                            <td class="py-2 text-right text-gray-800 font-mono">Rp
                                                {{ number_format($ang->jumlah, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="bg-gray-50">
                                        <td class="py-2 font-bold text-gray-800">Total</td>
                                        <td class="py-2 text-right font-bold text-maroon-soft font-mono">Rp
                                            {{ number_format($kegiatan->anggaran->sum('jumlah'), 0, ',', '.') }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Right Column - Sidebar -->
            <div class="space-y-6">
                <!-- Responsible Person -->
                <div class="bg-white rounded-xl shadow-card p-6">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-user-tie text-maroon-soft mr-2"></i>
                        Penanggung Jawab
                    </h2>

                    <div class="flex items-center">
                        <div
                            class="h-16 w-16 rounded-full bg-gradient-to-r from-maroon-soft to-[#9B4D7A] flex items-center justify-center text-white text-xl font-semibold">
                            {{ strtoupper(substr($kegiatan->user->name, 0, 1)) }}
                        </div>
                        <div class="ml-4">
                            <h3 class="font-medium text-gray-900">{{ $kegiatan->user->name }}</h3>
                            <p class="text-sm text-gray-500 capitalize">{{ $kegiatan->user->role }}</p>
                            <div class="mt-2 flex items-center text-sm text-gray-600">
                                <i class="fas fa-envelope mr-2"></i>
                                {{ $kegiatan->user->email }}
                            </div>
                            @if($kegiatan->user->phone)
                                <div class="flex items-center text-sm text-gray-600 mt-1">
                                    <i class="fas fa-phone mr-2"></i>
                                    {{ $kegiatan->user->phone }}
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="mt-6">
                        <a href="mailto:{{ $kegiatan->user->email }}"
                            class="w-full btn px-4 py-2 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 font-bold text-sm flex items-center justify-center transition-all">
                            <i class="fas fa-envelope mr-2"></i> Kirim Email
                        </a>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-xl shadow-card p-6">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">Aksi Cepat</h2>

                    <div class="space-y-3">
                        <a href="{{ route('staff.laporan.create', ['kegiatan_id' => $kegiatan->id]) }}"
                            class="flex items-center p-3 bg-green-50 hover:bg-green-100 rounded-lg text-green-700 transition-all">
                            <i class="fas fa-file-signature text-lg mr-3"></i>
                            <div>
                                <p class="font-medium">Buat Laporan</p>
                                <p class="text-sm">Laporan kegiatan ini</p>
                            </div>
                        </a>

                        <a href="{{ route('staff.anggaran.create', ['kegiatan_id' => $kegiatan->id]) }}"
                            class="flex items-center p-3 bg-purple-50 hover:bg-purple-100 rounded-lg text-purple-700 transition-all">
                            <i class="fas fa-money-bill-wave text-lg mr-3"></i>
                            <div>
                                <p class="font-medium">Tambah Anggaran</p>
                                <p class="text-sm">Alokasi dana</p>
                            </div>
                        </a>

                        <button type="button" onclick="confirmDelete()"
                            class="w-full flex items-center p-3 bg-red-50 hover:bg-red-100 rounded-lg text-red-700 transition-all">
                            <i class="fas fa-trash-alt text-lg mr-3"></i>
                            <div class="text-left">
                                <p class="font-medium">Hapus Kegiatan</p>
                                <p class="text-sm">Hapus permanen</p>
                            </div>
                        </button>

                        <form id="delete-form" action="{{ route('staff.kegiatan.destroy', $kegiatan->id) }}" method="POST"
                            class="hidden">
                            @csrf
                            @method('DELETE')
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function confirmDelete() {
                if (confirm('Apakah Anda yakin ingin menghapus kegiatan ini? Tindakan ini tidak dapat dibatalkan.')) {
                    document.getElementById('delete-form').submit();
                }
            }
        </script>
    @endpush
@endsection