@extends('layouts.app')

@section('title', 'Detail Barang - ' . $barang->nama_barang)
@section('page-title', 'Detail Barang - ' . $barang->nama_barang)

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-lg shadow-md border border-slate-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-sm font-semibold text-slate-700">
                    Detail Data Barang
                </h3>
                <div class="flex flex-row gap-5">
                    <div class="flex flex-row gap-2">
                        <a href="{{ route('barang.edit', $barang->id) }}" 
                            class="px-2 py-1 text-sm text-blue-600 hover:bg-blue-100 rounded-lg bg-blue-50">
                            Edit
                        </a>
                        <button type="button" onclick="openDeleteModal({{ $barang->id }}, '{{ addslashes($barang->nama_barang) }}')"
                            class="px-2 py-1 text-sm text-red-600 hover:bg-red-100 rounded-lg bg-red-50">
                            Delete
                        </button>
                    </div>
                    <a href="{{ route('barang.index') }}"
                        class="inline-flex items-center gap-1.5 text-sm text-slate-500 hover:text-slate-700 font-medium transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Kembali
                    </a>
                </div>
            </div>

            <div class="px-6 py-5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- Nama Barang --}}
                    <div class="bg-slate-50 p-4 rounded-lg border border-slate-100 col-span-2">
                        <div class="flex items-center justify-between">
                            <div class="flex flex-col gap-1">
                                <p class="text-3xl font-bold text-slate-800">{{ $barang->nama_barang }}</p>
                                <span class="text-md text-slate-500">{{ $barang->kategori->nama_kategori }}</span>
                            </div>
                            <span class="py-1 px-2 rounded-lg text-xl font-bold
                                {{ $barang->jumlah_stok == 0 ? 'bg-red-100 text-red-700' :
                                    ($barang->jumlah_stok <= $barang->stok_minimum ? 'bg-amber-100 text-amber-700' : 
                                    'bg-emerald-100 text-emerald-700') }}">
                                {{ $barang->jumlah_stok }} {{ $barang->satuan }}
                            </span>
                        </div>
                    </div>
                    {{-- Foto Barang --}}
                    <div>
                        @if ($barang->foto_barang)
                            <div class="relative group rounded-lg overflow-hidden shadow-md border border-slate-100 bg-white hover:shadow-lg transition-all duration-300 cursor-pointer">
                                <img src="{{ asset('storage/' . $barang->foto_barang) }}"
                                    alt="{{ $barang->nama_barang }}"
                                    class="w-full h-auto object-cover"
                                    onclick="openImageModal('{{ asset('storage/' . $barang->foto_barang) }}')">
                            </div>
                        @else
                            <div class="w-full h-48 rounded-lg bg-slate-50 border-2 border-dashed border-slate-200 flex flex-col items-center justify-center text-slate-400">
                                <svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span class="text-sm">Tidak ada foto</span>
                            </div>
                        @endif
                    </div>
                    {{-- informasi barang --}}
                    <div>
                        {{-- Harga Beli --}}
                        <div class="flex items-center justify-between py-2 border-b border-slate-100">
                            <span class="text-sm text-slate-500">Harga beli</span>
                            <span class="text-sm font-semibold text-slate-800">Rp. {{ $barang->harga_beli }}</span>
                        </div>
                        {{-- Harga Jual --}}
                        <div class="flex items-center justify-between py-2 border-b border-slate-100">
                            <span class="text-sm text-slate-500">Harga jual</span>
                            <span class="text-sm font-semibold text-slate-800">Rp. {{ $barang->harga_jual }}</span>
                        </div>
                        {{-- Berat --}}
                        <div class="flex items-center justify-between py-2 border-b border-slate-100">
                            <span class="text-sm text-slate-500">Berat / Ukuran</span>
                            <span class="text-sm font-semibold text-slate-800">{{ $barang->berat_ukuran }} gram</span>
                        </div>
                        {{-- Stok Minimum --}}
                        <div class="flex items-center justify-between py-2 border-b border-slate-100">
                            <span class="text-sm text-slate-500">Stok minimum</span>
                            <span class="text-sm font-semibold text-slate-800">{{ $barang->stok_minimum }} {{ $barang->satuan }}</span>
                        </div>
                        {{-- Lokasi Simpan --}}
                        <div class="flex items-center justify-between py-2 border-b border-slate-100">
                            <span class="text-sm text-slate-500">Lokasi simpan</span>
                            <span class="text-sm font-semibold text-slate-800">{{ $barang->lokasi_simpan }}</span>
                        </div>
                    </div>
                    <div class="bg-slate-50 p-4 rounded-lg border border-slate-100 col-span-2">
                        <p class="text-sm text-slate-500">Deskripsi</p>
                        <div class="flex mt-2">
                            <span class="text-sm font-semibold text-slate-800">
                                {{ $barang->deskripsi }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Image Modal --}}
    <div id="imageModal" class="fixed inset-0 z-50 hidden">
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" onclick="closeImageModal()"></div>
        <div class="fixed inset-0 flex items-center justify-center p-4">
            <div class="bg-white rounded-lg shadow-2xl max-w-2xl w-full relative transform transition-all">
                <button type="button" onclick="closeImageModal()"
                        class="absolute -top-10 right-0 text-white hover:text-slate-300 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
                <img id="modalImage" src="" alt="" class="w-full h-auto rounded-lg">
            </div>
        </div>
    </div>

    {{-- Delete Confirmation Modal --}}
    <div id="deleteModal" class="fixed inset-0 z-50 hidden">
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" onclick="closeDeleteModal()"></div>
        <div class="fixed inset-0 flex items-center justify-center p-4">
            <div class="bg-white rounded-xl shadow-2xl w-full max-w-sm p-6 relative transform transition-all">
                <div class="flex items-center justify-center w-12 h-12 mx-auto rounded-full bg-red-100 mb-4">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-slate-800 text-center mb-1">Hapus Barang?</h3>
                <p class="text-sm text-slate-500 text-center mb-6">
                    Apakah kamu yakin ingin menghapus <strong id="deleteItemName" class="text-slate-700"></strong>? Tindakan ini tidak bisa dibatalkan.
                </p>
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="flex gap-3">
                        <button type="button" onclick="closeDeleteModal()"
                                class="flex-1 px-4 py-2.5 bg-slate-100 text-slate-700 text-sm font-medium rounded-lg hover:bg-slate-200 transition-colors duration-200">
                            Batal
                        </button>
                        <button type="submit"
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
    function openDeleteModal(id, name) {
        document.getElementById('deleteForm').action = '/barang/' + id;
        document.getElementById('deleteItemName').textContent = name;
        document.getElementById('deleteModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.add('hidden');
        document.body.style.overflow = '';
    }

    // Close modal on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeDeleteModal();
        }
    });
</script>
@endpush