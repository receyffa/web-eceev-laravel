<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Portofolio extends Model
{
    use HasFactory;

    protected $table = 'tbl_portofolio';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'nama_proyek',
        'deskripsi',
        'gambar',
        'link_proyek',
    ];
}