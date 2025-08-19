<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // ✅ perbaikan
use Illuminate\Database\Eloquent\Model;

class konten extends Model
{
    use HasFactory; // ✅ jangan lupa panggil trait-nya

    protected $table = 'datakonten';

    protected $fillable = ['judul', 'isi', 'detil'];
}
