@extends('layouts.app')

@section('title', 'Bantuan')
@section('page-title', 'Bantuan & Panduan')

@section('content')
    <div class="max-w-3xl mx-auto space-y-6">

        {{-- Panduan Penggunaan --}}
        <div class="bg-white rounded-lg shadow-md border border-slate-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100">
                <h3 class="text-sm font-semibold text-slate-700">Panduan Penggunaan Frozeria</h3>
            </div>
            <div class="p-6 space-y-4">
                <div class="flex gap-4">
                    <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-sky-50 text-sky-600 font-bold text-sm shrink-0">1</div>
                    <div>
                        <h4 class="text-sm font-semibold text-slate-700">Dashboard Barang</h4>
                        <p class="text-sm text-slate-500 mt-0.5">Lihat ringkasan stok, cari barang berdasarkan nama, dan filter berdasarkan kategori. Kartu indikator di atas menunjukkan total barang, stok menipis (≤ stok minimum), stok habis (0), dan total kategori.</p>
                    </div>
                </div>
                <div class="flex gap-4">
                    <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-sky-50 text-sky-600 font-bold text-sm shrink-0">2</div>
                    <div>
                        <h4 class="text-sm font-semibold text-slate-700">Tambah / Edit Barang</h4>
                        <p class="text-sm text-slate-500 mt-0.5">Klik tombol "Tambah Barang" untuk menambahkan item baru. Isi semua kolom wajib (ditandai *). Untuk mengubah data, klik ikon Edit pada baris tabel.</p>
                    </div>
                </div>
                <div class="flex gap-4">
                    <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-sky-50 text-sky-600 font-bold text-sm shrink-0">3</div>
                    <div>
                        <h4 class="text-sm font-semibold text-slate-700">Hapus Barang</h4>
                        <p class="text-sm text-slate-500 mt-0.5">Klik ikon Hapus pada tabel. Konfirmasi di modal yang muncul. Data yang dihapus tidak bisa dikembalikan.</p>
                    </div>
                </div>
                <div class="flex gap-4">
                    <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-sky-50 text-sky-600 font-bold text-sm shrink-0">4</div>
                    <div>
                        <h4 class="text-sm font-semibold text-slate-700">Detail Barang</h4>
                        <p class="text-sm text-slate-500 mt-0.5">Klik ikon mata pada kolom aksi di tabel untuk melihat detail lengkap barang, termasuk foto, harga, berat, dan deskripsi.</p>
                    </div>
                </div>
                <div class="flex gap-4">
                    <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-sky-50 text-sky-600 font-bold text-sm shrink-0">5</div>
                    <div>
                        <h4 class="text-sm font-semibold text-slate-700">Kelola Kategori</h4>
                        <p class="text-sm text-slate-500 mt-0.5">Buka menu Kategori untuk menambah, mengedit, atau menghapus kategori produk. Gunakan search bar untuk mencari kategori. Kategori yang masih memiliki barang tidak bisa dihapus.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- FAQ --}}
        <div class="bg-white rounded-lg shadow-md border border-slate-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100">
                <h3 class="text-sm font-semibold text-slate-700">Pertanyaan Umum (FAQ)</h3>
            </div>
            <div class="divide-y divide-slate-100">
                <div class="px-6 py-4">
                    <h4 class="text-sm font-semibold text-slate-700">Apa itu "Stok Menipis"?</h4>
                    <p class="text-sm text-slate-500 mt-1">Barang yang stoknya lebih dari 0 tapi kurang dari atau sama dengan stok minimum yang ditentukan untuk masing-masing barang. Segera lakukan restocking untuk menghindari kehabisan stok.</p>
                </div>
                <div class="px-6 py-4">
                    <h4 class="text-sm font-semibold text-slate-700">Bagaimana cara upload foto barang?</h4>
                    <p class="text-sm text-slate-500 mt-1">Pada form tambah/edit barang, klik "Choose File" pada kolom Foto Barang. Format yang didukung: JPG, JPEG, PNG, WebP (maks 2MB).</p>
                </div>
                <div class="px-6 py-4">
                    <h4 class="text-sm font-semibold text-slate-700">Kenapa kategori tidak bisa dihapus?</h4>
                    <p class="text-sm text-slate-500 mt-1">Kategori yang masih memiliki barang terkait tidak bisa dihapus. Hapus atau pindahkan semua barang dari kategori tersebut terlebih dahulu.</p>
                </div>
            </div>
        </div>

        {{-- Identitas Developer --}}
        <div class="bg-white rounded-lg shadow-md border border-slate-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100">
                <h3 class="text-sm font-semibold text-slate-700">Identitas Developer</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider mb-1">Nama</label>
                        <p class="text-sm text-slate-700 font-medium bg-slate-50 px-4 py-2.5 rounded-lg border border-slate-200">Muhammad Yoanvari Al Farizi</p>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider mb-1">NIM</label>
                        <p class="text-sm text-slate-700 font-medium bg-slate-50 px-4 py-2.5 rounded-lg border border-slate-200">2241720096</p>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider mb-1">Kelas</label>
                        <p class="text-sm text-slate-700 font-medium bg-slate-50 px-4 py-2.5 rounded-lg border border-slate-200">TI-4D</p>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider mb-1">Email</label>
                        <p class="text-sm text-slate-700 font-medium bg-slate-50 px-4 py-2.5 rounded-lg border border-slate-200">yoanvari123@gmail.com</p>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider mb-1">Nomor Telepon</label>
                        <p class="text-sm text-slate-700 font-medium bg-slate-50 px-4 py-2.5 rounded-lg border border-slate-200">082139516524</p>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider mb-1">Alamat</label>
                        <p class="text-sm text-slate-700 font-medium bg-slate-50 px-4 py-2.5 rounded-lg border border-slate-200">Kediri, Jawa Timur</p>
                    </div>
                </div>
                <p class="text-xs text-slate-400 mt-4 text-center">© {{ date('Y') }} Frozeria — Sistem Manajemen Stok Makanan Beku</p>
            </div>
        </div>

    </div>
@endsection
