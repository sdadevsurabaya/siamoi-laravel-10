<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\Relations\Model;

class HeaderTLog extends Model
{
    use HasFactory;
    protected $table = 'header_t_log';
public $timestamps = false;
protected $guarded = ['id'];


}
