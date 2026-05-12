<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $fillable = [
        'nama_kategori',
        'deskripsi',
    ];

    /**
     * Get the barangs for the kategori.
     */
    public function barangs()
    {
        return $this->hasMany(Barang::class);
    }
}
