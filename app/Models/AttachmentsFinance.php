<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

    class AttachmentsFinance extends Model
    {
        use HasFactory;
        protected $table = 'attachments_finance';
    public $timestamps = false;
    protected $guarded = ['id'];

    public function finance(): BelongsTo
{
    return $this->belongsTo(TransFinance::class, 'id_trans_finance');
}

    }
