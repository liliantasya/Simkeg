@extends('layouts.app')

@section('title', 'Tambah Kegiatan Baru')

@section('content')
    <div class="max-w-3xl mx-auto space-y-6 animate-fade-in">
            <!-- Breadcrumb / Back Link -->
            <div class="mb-4">
                <a href="{{ route('staff.kegiatan.index') }}"
                    class="inline-flex items-center text-sm font-bold text-slate-500 hover:text-maroon-soft transition-all">
                    <i class="fas fa-arrow-left mr-2"></i> Kembali ke Daftar Kegiatan
                </a>
            </div>

            <div class="bg-white rounded-xl shadow-card overflow-hidden">
                <!-- Header Section -->
                <div class="p-6 border-b border-gray-100 bg-slate-50/50">
                    <h2 class="text-xl font-bold text-gray-800">Tambah Kegiatan Baru</h2>
                    <p class="text-sm text-gray-500 mt-1">Isi detail informasi untuk mendaftarkan kegiatan baru ke dalam sistem.</p>
                </div>

                <!-- Main Form Section -->
                <form action="{{ route('staff.kegiatan.store') }}" method="POST" enctype="multipart/form-data" class="p-8">
                    @csrf

                    <div class="space-y-6">
                        <!-- Judul -->
                        <div>
                            <label for="judul" class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">
                                Judul Kegiatan <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="judul" id="judul" value="{{ old('judul') }}" required
                                class="w-full rounded-lg border-slate-200 focus:ring-maroon-soft focus:border-maroon-soft transition-all text-sm font-medium"
                                placeholder="Contoh: Rapat Koordinasi Program Kerja">
                            @error('judul')
                                <p class="text-rose-500 text-[10px] font-bold mt-1 uppercase tracking-wider">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Grid: Tanggal & Waktu -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="tanggal" class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">
                                    Tanggal Pelaksanaan <span class="text-rose-500">*</span>
                                </label>
                                <input type="date" name="tanggal" id="tanggal" value="{{ old('tanggal') }}" required
                                    class="w-full rounded-lg border-slate-200 focus:ring-maroon-soft focus:border-maroon-soft transition-all text-sm font-medium">
                                @error('tanggal')
                                    <p class="text-rose-500 text-[10px] font-bold mt-1 uppercase tracking-wider">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="waktu_mulai" class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">
                                    Waktu Mulai
                                </label>
                                <input type="time" name="waktu_mulai" id="waktu_mulai" value="{{ old('waktu_mulai') }}"
                                    class="w-full rounded-lg border-slate-200 focus:ring-maroon-soft focus:border-maroon-soft transition-all text-sm font-medium">
                                @error('waktu_mulai')
                                    <p class="text-rose-500 text-[10px] font-bold mt-1 uppercase tracking-wider">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Lokasi -->
                        <div>
                            <label for="lokasi" class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">
                                Lokasi <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="lokasi" id="lokasi" value="{{ old('lokasi') }}" required
                                class="w-full rounded-lg border-slate-200 focus:ring-maroon-soft focus:border-maroon-soft transition-all text-sm font-medium"
                                placeholder="Contoh: Ruang Meeting Lantai 2 / Aula Gedung">
                            @error('lokasi')
                                <p class="text-rose-500 text-[10px] font-bold mt-1 uppercase tracking-wider">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Penanggung Jawab -->
                        <div>
                            <label for="user_id" class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">
                                Penanggung Jawab
                            </label>
                            <select name="user_id" id="user_id"
                                class="w-full rounded-lg border-slate-200 focus:ring-maroon-soft focus:border-maroon-soft transition-all text-sm font-medium">
                                <option value="">-- Pilih Penanggung Jawab --</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id')
                                <p class="text-rose-500 text-[10px] font-bold mt-1 uppercase tracking-wider">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Prioritas -->
                        <div>
                            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Prioritas</label>
                            <div class="grid grid-cols-3 gap-3">
                                @foreach(['rendah', 'sedang', 'tinggi'] as $p)
                                    <label class="relative cursor-pointer">
                                        <input type="radio" name="prioritas" value="{{ $p }}" class="sr-only peer" {{ old('prioritas', 'rendah') == $p ? 'checked' : '' }}>
                                        <div class="w-full py-2.5 text-center text-xs font-black uppercase tracking-widest rounded-lg border-2 border-slate-100 bg-slate-50 text-slate-400 peer-checked:border-maroon-soft peer-checked:bg-maroon-soft/5 peer-checked:text-maroon-soft transition-all">
                                            {{ $p }}
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                            @error('prioritas')
                                <p class="text-rose-500 text-[10px] font-bold mt-1 uppercase tracking-wider">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div class="hidden">
                            <input type="hidden" name="status" value="pending">
                        </div>

                        <!-- Deskripsi -->
                        <div>
                            <label for="deskripsi" class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">
                                Deskripsi Kegiatan <span class="text-rose-500">*</span>
                            </label>
                            <textarea name="deskripsi" id="deskripsi" rows="5" required
                                class="w-full rounded-lg border-slate-200 focus:ring-maroon-soft focus:border-maroon-soft transition-all text-sm font-medium"
                                placeholder="Jelaskan detail dan tujuan kegiatan ini secara spesifik...">{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')
                                <p class="text-rose-500 text-[10px] font-bold mt-1 uppercase tracking-wider">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- File Upload -->
                        <div>
                            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Lampiran Dokumen</label>
                            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-slate-200 border-dashed rounded-xl hover:border-maroon-soft transition-all bg-slate-50/30 group">
                                <div class="space-y-1 text-center">
                                    <i class="fas fa-file-upload text-4xl text-slate-300 group-hover:text-maroon-soft transition-colors mb-2"></i>
                                    <div class="flex text-sm text-slate-600">
                                        <label for="file" class="relative cursor-pointer bg-white rounded-md font-bold text-maroon-soft hover:text-maroon-soft/80 focus-within:outline-none px-1">
                                            <span>Klik untuk unggah file</span>
                                            <input id="file" name="file" type="file" class="sr-only">
                                        </label>
                                        <p class="pl-1">atau drag and drop</p>
                                    </div>
                                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-tighter">PDF, DOC, JPG up to 10MB</p>
                                    <p id="file-name" class="text-[10px] text-maroon-soft font-black mt-2 hidden italic"></p>
                                </div>
                            </div>
                            @error('file')
                                <p class="text-rose-500 text-[10px] font-bold mt-1 uppercase tracking-wider">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="mt-8 pt-6 border-t border-slate-100">
                        <button type="submit"
                            class="w-full py-4 bg-maroon-soft text-white rounded-xl font-black text-xs uppercase tracking-widest hover:brightness-110 transition-all shadow-lg shadow-maroon-soft/20 flex items-center justify-center">
                            <i class="fas fa-save mr-2"></i> Simpan Kegiatan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        @push('scripts')
            <script>
                // File upload name display
                document.getElementById('file').addEventListener('change', function() {
                    const label = document.getElementById('file-name');
                    if (this.files && this.files[0]) {
                        label.textContent = "File terpilih: " + this.files[0].name;
                        label.classList.remove('hidden');
                    } else {
                        label.classList.add('hidden');
                    }
                });

                // Form processing state
                document.querySelector('form').addEventListener('submit', function() {
                    const btn = this.querySelector('button[type="submit"]');
                    btn.innerHTML = '<i class="fas fa-circle-notch fa-spin mr-2"></i> Memproses...';
                    btn.disabled = true;
                    btn.classList.add('opacity-70', 'cursor-not-allowed');
                });
            </script>

            <style>
                @keyframes fade-in {
                    from { opacity: 0; transform: translateY(10px); }
                    to { opacity: 1; transform: translateY(0); }
                }
                .animate-fade-in {
                    animation: fade-in 0.5s ease-out forwards;
                }
            </style>
        @endpush
@endsection