<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    protected $table = 'tbl_skill';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'nama_skill',
        'deskripsi',
    ];
}