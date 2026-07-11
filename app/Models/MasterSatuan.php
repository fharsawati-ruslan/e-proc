k<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterSatuan extends Model
{
    use HasFactory;

    /**
     * Nama tabel
     */
    protected $table = 'master_satuans';

    /**
     * Mass Assignment
     */
    protected $fillable = [
        'kode',
        'nama',
        'deskripsi',
        'status',
    ];

    /**
     * Casting
     */
    protected $casts = [
        'status' => 'boolean',
    ];
}
