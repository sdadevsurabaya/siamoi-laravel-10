<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\Relations\Model;

class UrbanPostcode extends Model
{
    use HasFactory;
    protected $table = 'urban_postcode';
public $timestamps = false;
protected $guarded = ['id'];


}
