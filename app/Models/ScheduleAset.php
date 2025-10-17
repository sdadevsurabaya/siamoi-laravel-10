<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ScheduleAset extends Model
{
    use HasFactory;
    protected $table   = 'schedule_aset';
    public $timestamps = false;
    protected $guarded = ['id'];

    public function asset(): BelongsTo
    {
        return $this->belongsTo(DataAset::class, 'id_data_aset');
    }

    public function pic(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_pic');
    }

    public function services(): HasMany
    {
        return $this->hasMany(TransServices::class, 'id_schedule');
    }

}
