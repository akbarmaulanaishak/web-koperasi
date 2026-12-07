<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Simpanan extends Model
{
    use HasFactory;

    protected $table = 'simpanan';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'jenis_simpanan',
        'jumlah',
        'tanggal_simpan',
        'status',
        'bukti_transfer',
        'is_notified',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}