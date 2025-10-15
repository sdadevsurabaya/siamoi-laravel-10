<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

    class MasterLokasi extends Model
    {
        use HasFactory;
        protected $table = 'master_lokasi';
    public $timestamps = false;
    protected $guarded = ['id'];

    public function company(): BelongsTo
{
    return $this->belongsTo(MasterCompany::class, 'id_company');
}

public function assets(): HasMany
{
    return $this->hasMany(DataAset::class, 'id_lokasi');
}

public function rentalAssets(): HasMany
{
    return $this->hasMany(DataAsetSewa::class, 'id_lokasi');
}

    }
