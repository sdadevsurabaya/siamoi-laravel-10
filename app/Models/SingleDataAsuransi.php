<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SingleDataAsuransi extends Model
{
    protected $table    = 'data_asuransi';
    public $timestamps  = false;
    protected $fillable = ['id_data_aset', 'asuransi_name', 'asuransi_telp', 'asuransi_polis', 'asuransi_jenis', 'asuransi_masaberlaku'];
    protected $casts    = ['asuransi_masaberlaku' => 'date'];
    public function aset()
    {return $this->belongsTo(DataAset::class, 'id_data_aset');}
    public function vendor()
    {return $this->belongsTo(MasterVendor::class, 'asuransi_name');}
}
