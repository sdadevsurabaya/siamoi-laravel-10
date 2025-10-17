<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataPartsAset extends Model
{
    use HasFactory;
    protected $table    = 'data_parts_aset';
    public $timestamps  = false;
    protected $fillable = ['id_data_aset', 'part_name', 'part_desc'];
    public function aset()
    {return $this->belongsTo(DataAset::class, 'id_data_aset');}
}
