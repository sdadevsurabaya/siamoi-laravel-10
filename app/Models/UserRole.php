<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UserRole extends Model
{
    use HasFactory;

    protected $table = 'user_role';
    public $timestamps = false;

    protected $fillable = ['role'];

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'role_id');
    }

    public function accessMenus(): HasMany
    {
        return $this->hasMany(UserAccessMenu::class, 'role_id');
    }
}
