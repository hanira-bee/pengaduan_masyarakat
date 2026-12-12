<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    protected $guarded = ['id'];
    protected $fillable = [
        'admin_id',
        'nama_pengguna',
        'judul_pengaduan',
        'tgl_lapor',
        'status_laporan',
        'lokasi',
        'kategori',
        'deskripsi',
        'lampiran'
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }
}
