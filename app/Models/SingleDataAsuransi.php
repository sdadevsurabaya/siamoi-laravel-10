<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// // use Illuminate\Database\Eloquent\Relations\Model;

class SingleDataAsuransi extends Model
{
    use HasFactory;
    protected $table = 'single_data_asuransi';
public $timestamps = false;
protected $guarded = ['id'];


}
