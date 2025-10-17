<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupJenisAset extends Model
{
    use HasFactory;
    protected $table    = 'group_jenis_aset';
    public $timestamps  = false;
    protected $fillable = ['id_jenis_aset', 'kode_group_jenis_aset', 'nama_group_jenis_aset'];

    public function jenisAset()
    {return $this->belongsTo(JenisAset::class, 'id_jenis_aset');}
    public function assets()
    {return $this->hasMany(DataAset::class, 'id_group_jenis_aset');}
}
