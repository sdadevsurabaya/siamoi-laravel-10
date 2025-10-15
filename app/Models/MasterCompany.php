<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

    class MasterCompany extends Model
    {
        use HasFactory;
        protected $table = 'master_company';
    public $timestamps = false;
    protected $guarded = ['id'];

    public function locations(): HasMany
{
    return $this->hasMany(MasterLokasi::class, 'id_company');
}

    }
