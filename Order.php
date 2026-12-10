<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'kode_invoice', 'nama_pelanggan', 'no_hp', 'kategori_pelanggan',
        'service_id', 'berat_atau_jumlah', 'total_harga',
        'estimasi_selesai', 'status_cucian', 'status_bayar'
    ];

    protected $casts = [
        'estimasi_selesai' => 'datetime',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
