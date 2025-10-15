<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

    class AsetHistory extends Model
    {
        use HasFactory;
        protected $table = 'aset_history';
    public $timestamps = false;
    protected $guarded = ['id'];

    public function asset(): BelongsTo
{
    return $this->belongsTo(DataAset::class, 'id_data_aset');
}

public function user(): BelongsTo
{
    return $this->belongsTo(User::class, 'id_user');
}

    }
