<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'user';
    public $timestamps = false;

    protected $fillable = [
        'name','email','nik','unit','image',
        'password','role_id','is_active','date_created',
    ];

    protected $hidden = ['password','remember_token'];

    protected $casts = [
        'is_active' => 'integer',
        'date_created' => 'integer',
    ];

    // RELATIONS
    public function role(): BelongsTo
    {
        return $this->belongsTo(UserRole::class, 'role_id');
    }

    public function loginLogs(): HasMany
    {
        return $this->hasMany(LogUserLogin::class, 'id_user');
    }
}
