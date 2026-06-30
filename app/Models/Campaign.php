<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $table = 'campaigns';
    protected $primaryKey = 'id_campaign';
    public $incrementing = false; // Karena primary key berupa string manual
    protected $keyType = 'string';

    protected $fillable = [
        'id_campaign',
        'gambar',
        'nama_produk',
        'platform',
        'durasi',
        'biaya'
    ];
}
