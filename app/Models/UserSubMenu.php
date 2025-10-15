<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserSubMenu extends Model
{
    use HasFactory;

    protected $table   = 'user_sub_menu';
    public $timestamps = false;

    protected $fillable = ['menu_id', 'title', 'url', 'icon', 'is_active'];

    public function menu(): BelongsTo
    {
        return $this->belongsTo(UserMenu::class, 'menu_id');
    }
}
