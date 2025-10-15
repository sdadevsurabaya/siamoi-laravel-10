<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogUserLogin extends Model
{
    use HasFactory;

    protected $table   = 'log_userlogin';
    public $timestamps = false;

    protected $fillable = [
        'id_user', 'nama_user', 'user_login_time', 'user_logout_time',
    ];

    protected $casts = [
        'user_login_time'  => 'datetime',
        'user_logout_time' => 'datetime',
    ];
}
