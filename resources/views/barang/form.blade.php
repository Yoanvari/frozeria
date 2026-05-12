@extends('layouts.app')

@section('title', isset($barang) ? 'Edit Barang' : 'Tambah Barang')
@section('page-title', isset($barang) ? 'Edit Barang' : 'Tambah Barang')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-lg shadow-md border border-slate-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-sm font-semibold text-slate-700">
                    {{ isset($barang) ? 'Edit Data Barang' : 'Tambah Data Barang Baru' }}
                </h3>
                <a href="{{ route('barang.index') }}"
                   class="inline-flex items-center gap-1.5 text-sm text-slate-500 hover:text-slate-700 font-medium transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali
                </a>
            </div>

            <form method="POST"
                  action="{{ isset($barang) ? route('barang.update', $barang) : route('barang.store') }}"
                  enctype="multipart/form-data"
                  class="p-6 space-y-5">
                @csrf
                @if(isset($barang))
                    @method('PUT')
                @endif

                {{-- Kategori --}}
                <div>
                    <label for="kategori_id" class="block text-sm font-medium text-slate-700 mb-1.5">Kategori <span class="text-red-500">*</span></label>
                    <select name="kategori_id" id="kategori_id"
                            class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition-all @error('kategori_id') border-red-400 ring-1 ring-red-400 @enderror">
                        <option value="">Pilih Kategori</option>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" {{ old('kategori_id', $barang->kategori_id ?? '') == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori_id')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Nama Barang --}}
                <div>
                    <label for="nama_barang" class="block text-sm font-medium text-slate-700 mb-1.5">Nama Barang <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_barang" id="nama_barang"
                           value="{{ old('nama_barang', $barang->nama_barang ?? '') }}"
                           placeholder="Contoh: Nugget Ayam Premium"
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition-all @error('nama_barang') border-red-400 ring-1 ring-red-400 @enderror">
                    @error('nama_barang')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Stok & Minimum Grid --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="jumlah_stok" class="block text-sm font-medium text-slate-700 mb-1.5">Jumlah Stok <span class="text-red-500">*</span></label>
                        <input type="number" name="jumlah_stok" id="jumlah_stok"
                               value="{{ old('jumlah_stok', $barang->jumlah_stok ?? 0) }}" min="0"
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition-all @error('jumlah_stok') border-red-400 ring-1 ring-red-400 @enderror">
                        @error('jumlah_stok')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="stok_minimum" class="block text-sm font-medium text-slate-700 mb-1.5">Stok Minimum <span class="text-red-500">*</span></label>
                        <input type="number" name="stok_minimum" id="stok_minimum"
                               value="{{ old('stok_minimum', $barang->stok_minimum ?? 20) }}" min="0"
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition-all @error('stok_minimum') border-red-400 ring-1 ring-red-400 @enderror">
                        @error('stok_minimum')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="satuan" class="block text-sm font-medium text-slate-700 mb-1.5">Satuan <span class="text-red-500">*</span></label>
                        <select name="satuan" id="satuan"
                                class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition-all @error('satuan') border-red-400 ring-1 ring-red-400 @enderror">
                            <option value="">Pilih</option>
                            @foreach(['pcs', 'pack', 'box'] as $satuan)
                                <option value="{{ $satuan }}" {{ old('satuan', $barang->satuan ?? '') == $satuan ? 'selected' : '' }}>
                                    {{ ucfirst($satuan) }}
                                </option>
                            @endforeach
                        </select>
                        @error('satuan')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Harga Grid --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="harga_beli" class="block text-sm font-medium text-slate-700 mb-1.5">Harga Beli (Rp) <span class="text-red-500">*</span></label>
                        <input type="number" name="harga_beli" id="harga_beli"
                               value="{{ old('harga_beli', $barang->harga_beli ?? '') }}" min="0"
                               placeholder="25000"
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition-all @error('harga_beli') border-red-400 ring-1 ring-red-400 @enderror">
                        @error('harga_beli')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="harga_jual" class="block text-sm font-medium text-slate-700 mb-1.5">Harga Jual (Rp) <span class="text-red-500">*</span></label>
                        <input type="number" name="harga_jual" id="harga_jual"
                               value="{{ old('harga_jual', $barang->harga_jual ?? '') }}" min="0"
                               placeholder="35000"
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition-all @error('harga_jual') border-red-400 ring-1 ring-red-400 @enderror">
                        @error('harga_jual')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Berat & Lokasi --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="berat_ukuran" class="block text-sm font-medium text-slate-700 mb-1.5">Berat/Ukuran <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <input type="number" name="berat_ukuran" id="berat_ukuran"
                                   value="{{ old('berat_ukuran', $barang->berat_ukuran ?? '') }}"
                                   placeholder="500" min="0"
                                   class="w-full pl-4 pr-16 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition-all @error('berat_ukuran') border-red-400 ring-1 ring-red-400 @enderror">
                            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-sm text-slate-400 font-medium">gram</span>
                        </div>
                        @error('berat_ukuran')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="lokasi_simpan" class="block text-sm font-medium text-slate-700 mb-1.5">Lokasi Simpan <span class="text-red-500">*</span></label>
                        <input type="text" name="lokasi_simpan" id="lokasi_simpan"
                               value="{{ old('lokasi_simpan', $barang->lokasi_simpan ?? '') }}"
                               placeholder="Freezer A-1"
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition-all @error('lokasi_simpan') border-red-400 ring-1 ring-red-400 @enderror">
                        @error('lokasi_simpan')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Foto --}}
                <div>
                    <label for="foto_barang" class="block text-sm font-medium text-slate-700 mb-1.5">Foto Barang</label>
                    <input type="file" name="foto_barang" id="foto_barang" accept="image/*"
                           class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-700 file:mr-3 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-medium file:bg-sky-50 file:text-sky-600 hover:file:bg-sky-100 focus:outline-none focus:ring-2 focus:ring-sky-500 transition-all">
                    @error('foto_barang')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label for="deskripsi" class="block text-sm font-medium text-slate-700 mb-1.5">Deskripsi</label>
                    <textarea name="deskripsi" id="deskripsi" rows="3"
                              placeholder="Deskripsi opsional tentang barang..."
                              class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition-all resize-none @error('deskripsi') border-red-400 ring-1 ring-red-400 @enderror">{{ old('deskripsi', $barang->deskripsi ?? '') }}</textarea>
                    @error('deskripsi')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Actions --}}
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <a href="{{ route('barang.index') }}"
                       class="px-5 py-2.5 bg-slate-100 text-slate-600 text-sm font-medium rounded-lg hover:bg-slate-200 transition-colors duration-200">
                        Batal
                    </a>
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-5 py-2.5 bg-sky-600 text-white text-sm font-medium rounded-lg hover:bg-sky-700 focus:ring-2 focus:ring-sky-500 focus:ring-offset-2 transition-all duration-200 shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        {{ isset($barang) ? 'Perbarui Barang' : 'Simpan Barang' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
