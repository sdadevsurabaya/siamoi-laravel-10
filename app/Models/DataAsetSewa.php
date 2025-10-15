<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

    class DataAsetSewa extends Model
    {
        use HasFactory;
        protected $table = 'data_aset_sewa';
    public $timestamps = false;
    protected $guarded = ['id'];

    public function lokasi(): BelongsTo
{
    return $this->belongsTo(MasterLokasi::class, 'id_lokasi');
}

public function vendor(): BelongsTo
{
    return $this->belongsTo(MasterVendor::class, 'id_vendor');
}

public function pic(): BelongsTo
{
    return $this->belongsTo(User::class, 'checked_out_to');
}

public function histories(): HasMany
{
    return $this->hasMany(AsetHistorySewa::class, 'id_data_aset_sewa');
}

    }
