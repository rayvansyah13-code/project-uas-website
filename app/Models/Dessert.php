<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dessert extends Model
{
    protected $fillable = [
        'gambar',
        'nama_dessert',
        'komposisi',
        'harga',
        'kategori',
    ];
}