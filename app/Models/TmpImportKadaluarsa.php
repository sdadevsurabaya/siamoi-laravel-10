<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// // use Illuminate\Database\Eloquent\Relations\Model;

class TmpImportKadaluarsa extends Model
{
    use HasFactory;
    protected $table = 'tmp_import_kadaluarsa';
public $timestamps = false;
protected $guarded = ['id'];


}
