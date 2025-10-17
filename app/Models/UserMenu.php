<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UserMenu extends Model
{
    use HasFactory;

    protected $table   = 'user_menu';
    public $timestamps = false;

    protected $fillable = ['menu'];

    public function submenus(): HasMany
    {
        return $this->hasMany(UserSubMenu::class, 'menu_id')
            ->where('is_active', 1)
            ->orderByRaw('LOWER(title) ASC')
            ->orderBy('id', 'asc'); // tie-breaker
    }

    public function access(): HasMany
    {
        return $this->hasMany(UserAccessMenu::class, 'menu_id');
    }
}
