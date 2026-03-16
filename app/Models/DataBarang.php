<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataBarang extends Model
{
    protected $table = 'data_barangs';
    protected $primaryKey = 'id_barang';
    public $incrementing = false; // If `id_barang` is not auto-incrementing (UUID, for example)

    protected $fillable = ['id_barang', 'nama_barang', 'harga', 'stok', 'gambar'];
}
