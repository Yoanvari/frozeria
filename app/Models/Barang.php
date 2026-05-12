<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;
    protected $fillable = [
        'kategori_id',
        'nama_barang',
        'foto_barang',
        'jumlah_stok',
        'stok_minimum',
        'satuan',
        'harga_beli',
        'harga_jual',
        'berat_ukuran',
        'lokasi_simpan',
        'deskripsi',
    ];

    /**
     * Get the kategori that owns the barang.
     */
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
}
