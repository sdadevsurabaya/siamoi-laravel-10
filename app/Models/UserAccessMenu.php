<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserAccessMenu extends Model
{
    use HasFactory;

    protected $table = 'user_access_menu';
    public $timestamps = false;

    protected $fillable = ['role_id','menu_id'];

    public function role(): BelongsTo
    {
        return $this->belongsTo(UserRole::class, 'role_id');
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(UserMenu::class, 'menu_id');
    }
}
