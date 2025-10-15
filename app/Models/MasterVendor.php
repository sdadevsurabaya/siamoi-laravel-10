<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

    class MasterVendor extends Model
    {
        use HasFactory;
        protected $table = 'master_vendor';
    public $timestamps = false;
    protected $guarded = ['id'];

    public function finance(): HasMany
{
    return $this->hasMany(TransFinance::class, 'id_vendor');
}

public function rentalAssets(): HasMany
{
    return $this->hasMany(DataAsetSewa::class, 'id_vendor');
}

    }
