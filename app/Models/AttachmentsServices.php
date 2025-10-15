<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

    class AttachmentsServices extends Model
    {
        use HasFactory;
        protected $table = 'attachments_services';
    public $timestamps = false;
    protected $guarded = ['id'];

    public function service(): BelongsTo
{
    return $this->belongsTo(TransServices::class, 'id_trans_services');
}

    }
