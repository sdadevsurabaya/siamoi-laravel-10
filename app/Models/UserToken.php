<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserToken extends Model
{
    use HasFactory;

    protected $table = 'user_token';
    public $timestamps = false;

    protected $fillable = ['email','token','date_created'];

    protected $casts = [
        'date_created' => 'integer',
    ];
}
