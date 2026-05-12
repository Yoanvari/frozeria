@extends('layouts.app')

@section('title', 'Kategori')
@section('page-title', 'Kelola Kategori')

@section('content')
    <div class="max-w-3xl mx-auto space-y-6">

        {{-- Add Kategori Form --}}
        <div class="bg-white rounded-lg shadow-md border border-slate-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100">
                <h3 class="text-sm font-semibold text-slate-700">Tambah Kategori Baru</h3>
            </div>
            <form method="POST" action="{{ route('kategori.store') }}" class="p-6">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="nama_kategori" class="block text-sm font-medium text-slate-700 mb-1.5">Nama Kategori <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_kategori" id="nama_kategori"
                               value="{{ old('nama_kategori') }}"
                               placeholder="Contoh: Seafood"
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition-all @error('nama_kategori') border-red-400 ring-1 ring-red-400 @enderror">
                        @error('nama_kategori')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="deskripsi" class="block text-sm font-medium text-slate-700 mb-1.5">Deskripsi</label>
                        <input type="text" name="deskripsi" id="deskripsi"
                               value="{{ old('deskripsi') }}"
                               placeholder="Deskripsi opsional"
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition-all">
                    </div>
                </div>
                <div class="flex justify-end mt-4">
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-5 py-2.5 bg-sky-600 text-white text-sm font-medium rounded-lg hover:bg-sky-700 focus:ring-2 focus:ring-sky-500 focus:ring-offset-2 transition-all duration-200 shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Tambah Kategori
                    </button>
                </div>
            </form>
        </div>

        {{-- Kategori List --}}
        <div class="bg-white rounded-lg shadow-md border border-slate-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 space-y-3">
                <h3 class="text-sm font-semibold text-slate-700">Daftar Kategori</h3>
                {{-- Search Bar --}}
                <form method="GET" action="{{ route('kategori.index') }}" class="flex gap-2">
                    <div class="relative flex-1">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Cari nama kategori..."
                               class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition-all">
                    </div>
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 px-4 py-2 bg-sky-600 text-white text-sm font-medium rounded-lg hover:bg-sky-700 transition-all duration-200 shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        Cari
                    </button>
                    @if(request('search'))
                        <a href="{{ route('kategori.index') }}"
                           class="inline-flex items-center px-4 py-2 bg-slate-100 text-slate-600 text-sm font-medium rounded-lg hover:bg-slate-200 transition-all duration-200">
                            Reset
                        </a>
                    @endif
                </form>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-slate-50 text-left">
                            <th class="px-5 py-3 font-semibold text-slate-500 text-xs uppercase tracking-wider">No</th>
                            <th class="px-5 py-3 font-semibold text-slate-500 text-xs uppercase tracking-wider">Nama Kategori</th>
                            <th class="px-5 py-3 font-semibold text-slate-500 text-xs uppercase tracking-wider">Deskripsi</th>
                            <th class="px-5 py-3 font-semibold text-slate-500 text-xs uppercase tracking-wider">Jumlah Barang</th>
                            <th class="px-5 py-3 font-semibold text-slate-500 text-xs uppercase tracking-wider text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($kategoris as $index => $kategori)
                            <tr class="hover:bg-slate-50/50 transition-colors duration-150">
                                <td class="px-5 py-3.5 text-slate-500 font-medium">{{ $index + 1 }}</td>
                                <td class="px-5 py-3.5 font-medium text-slate-800">{{ $kategori->nama_kategori }}</td>
                                <td class="px-5 py-3.5 text-slate-500">{{ $kategori->deskripsi ?? '-' }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-sky-50 text-sky-700">
                                        {{ $kategori->barangs_count }} barang
                                    </span>
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center justify-center gap-1">
                                        <button onclick="openEditKategoriModal({{ $kategori->id }}, '{{ addslashes($kategori->nama_kategori) }}', '{{ addslashes($kategori->deskripsi ?? '') }}')"
                                                class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-sky-600 hover:bg-sky-50 transition-colors duration-200" title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </button>
                                        <button onclick="openDeleteKategoriModal({{ $kategori->id }}, '{{ addslashes($kategori->nama_kategori) }}', {{ $kategori->barangs_count }})"
                                                class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-red-500 hover:bg-red-50 transition-colors duration-200" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-sm text-slate-400">Belum ada kategori</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Edit Kategori Modal --}}
    <div id="editKategoriModal" class="fixed inset-0 z-50 hidden">
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" onclick="closeEditKategoriModal()"></div>
        <div class="fixed inset-0 flex items-center justify-center p-4">
            <div class="bg-white rounded-xl shadow-2xl w-full max-w-md p-6 relative">
                <h3 class="text-lg font-semibold text-slate-800 mb-4">Edit Kategori</h3>
                <form id="editKategoriForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="space-y-4">
                        <div>
                            <label for="edit_nama_kategori" class="block text-sm font-medium text-slate-700 mb-1.5">Nama Kategori <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_kategori" id="edit_nama_kategori"
                                   class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition-all">
                        </div>
                        <div>
                            <label for="edit_deskripsi" class="block text-sm font-medium text-slate-700 mb-1.5">Deskripsi</label>
                            <input type="text" name="deskripsi" id="edit_deskripsi"
                                   class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition-all">
                        </div>
                    </div>
                    <div class="flex gap-3 mt-6">
                        <button type="button" onclick="closeEditKategoriModal()"
                                class="flex-1 px-4 py-2.5 bg-slate-100 text-slate-700 text-sm font-medium rounded-lg hover:bg-slate-200 transition-colors duration-200">
                            Batal
                        </button>
                        <button type="submit"
                                class="flex-1 px-4 py-2.5 bg-sky-600 text-white text-sm font-medium rounded-lg hover:bg-sky-700 transition-colors duration-200 shadow-sm">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Delete Kategori Modal --}}
    <div id="deleteKategoriModal" class="fixed inset-0 z-50 hidden">
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" onclick="closeDeleteKategoriModal()"></div>
        <div class="fixed inset-0 flex items-center justify-center p-4">
            <div class="bg-white rounded-xl shadow-2xl w-full max-w-sm p-6 relative">
                <div class="flex items-center justify-center w-12 h-12 mx-auto rounded-full bg-red-100 mb-4">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-slate-800 text-center mb-1">Hapus Kategori?</h3>
                <p id="deleteKategoriMessage" class="text-sm text-slate-500 text-center mb-6"></p>
                <form id="deleteKategoriForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="flex gap-3">
                        <button type="button" onclick="closeDeleteKategoriModal()"
                                class="flex-1 px-4 py-2.5 bg-slate-100 text-slate-700 text-sm font-medium rounded-lg hover:bg-slate-200 transition-colors duration-200">
                            Batal
                        </button>
                        <button type="submit" id="deleteKategoriBtn"
                                class="flex-1 px-4 py-2.5 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition-colors duration-200 shadow-sm">
                            Ya, Hapus
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Edit Modal
    function openEditKategoriModal(id, name, deskripsi) {
        document.getElementById('editKategoriForm').action = '/kategori/' + id;
        document.getElementById('edit_nama_kategori').value = name;
        document.getElementById('edit_deskripsi').value = deskripsi;
        document.getElementById('editKategoriModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeEditKategoriModal() {
        document.getElementById('editKategoriModal').classList.add('hidden');
        document.body.style.overflow = '';
    }

    // Delete Modal
    function openDeleteKategoriModal(id, name, count) {
        document.getElementById('deleteKategoriForm').action = '/kategori/' + id;
        if (count > 0) {
            document.getElementById('deleteKategoriMessage').innerHTML = 'Kategori <strong class="text-slate-700">' + name + '</strong> masih memiliki ' + count + ' barang. Hapus atau pindahkan barang terlebih dahulu.';
            document.getElementById('deleteKategoriBtn').disabled = true;
            document.getElementById('deleteKategoriBtn').classList.add('opacity-50', 'cursor-not-allowed');
        } else {
            document.getElementById('deleteKategoriMessage').innerHTML = 'Apakah kamu yakin ingin menghapus kategori <strong class="text-slate-700">' + name + '</strong>?';
            document.getElementById('deleteKategoriBtn').disabled = false;
            document.getElementById('deleteKategoriBtn').classList.remove('opacity-50', 'cursor-not-allowed');
        }
        document.getElementById('deleteKategoriModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeDeleteKategoriModal() {
        document.getElementById('deleteKategoriModal').classList.add('hidden');
        document.body.style.overflow = '';
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeEditKategoriModal();
            closeDeleteKategoriModal();
        }
    });
</script>
@endpush
