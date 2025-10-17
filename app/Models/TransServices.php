<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TransServices extends Model
{
    use HasFactory;
    protected $table   = 'trans_services';
    public $timestamps = false;
    protected $guarded = ['id'];

    public function asset(): BelongsTo
    {
        return $this->belongsTo(DataAset::class, 'id_data_aset');
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(ScheduleAset::class, 'id_schedule');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(AttachmentsServices::class, 'id_trans_services');
    }

}
