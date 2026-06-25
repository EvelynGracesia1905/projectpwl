<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class pelanggan extends Model
{
    use HasFactory;

    protected $table = 'pelanggans'; // Nama tabel di database
    protected $fillable = ['nama_pelanggan', 'email', 'nomor_telepon', 'alamat'];
}
