<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendidikan extends Model
{
    protected $table = 'tbl_pendidikan';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'jenjang',
        'institusi',
        'tahun_masuk',
        'tahun_lulus',
    ];
}
