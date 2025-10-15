<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// // use Illuminate\Database\Eloquent\Relations\Model;

class ScheduleDataAsuransi extends Model
{
    use HasFactory;
    protected $table = 'schedule_data_asuransi';
public $timestamps = false;
protected $guarded = ['id'];


}
