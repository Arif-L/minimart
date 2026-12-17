<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';
    protected $primaryKey = 'id_barang';
    public $timestamps = false;

    protected $fillable = [
        'id_kategori',
        'id_supplier',
        'nama_barang',
        'satuan',
        'harga_beli',
        'harga_jual',
        'stok',
    ];
}