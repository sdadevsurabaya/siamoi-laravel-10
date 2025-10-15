<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

    class MasterStatus extends Model
    {
        use HasFactory;
        protected $table = 'master_status';
    public $timestamps = false;
    protected $guarded = ['id'];

    public function assets(): HasMany
{
    return $this->hasMany(DataAset::class, 'id_status');
}

    }
