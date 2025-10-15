<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

    class AsetHistorySewa extends Model
    {
        use HasFactory;
        protected $table = 'aset_historysewa';
    public $timestamps = false;
    protected $guarded = ['id'];

    public function assetSewa(): BelongsTo
{
    return $this->belongsTo(DataAsetSewa::class, 'id_data_aset_sewa');
}

public function user(): BelongsTo
{
    return $this->belongsTo(User::class, 'id_user');
}

    }
