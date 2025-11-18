<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';
    protected $primaryKey = 'id_barang';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'nama_barang',
        'deskripsi_barang',
        'stok_barang',
        'harga_barang',
        'kategori_id'
    ];

    // RELASI YANG BENAR
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }
}
