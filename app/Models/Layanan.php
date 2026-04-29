<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $fillable = [
        'nama',
        'kategori',
        'deskripsi',
        'harga',
        'satuan',
        'status',
    ];
}