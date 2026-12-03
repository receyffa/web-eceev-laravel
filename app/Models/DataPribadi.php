<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataPribadi extends Model
{
    protected $table = 'tbl_data_pribadi';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'nama',
        'deskripsi',
        'email',
        'telepon',
        'alamat',
        'foto',
    ];
}
