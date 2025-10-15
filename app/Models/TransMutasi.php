<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

    class TransMutasi extends Model
    {
        use HasFactory;
        protected $table = 'trans_mutasi';
    public $timestamps = false;
    protected $guarded = ['id'];

    public function asset(): BelongsTo
{
    return $this->belongsTo(DataAset::class, 'mutasi_id_data_aset');
}

public function lokasi(): BelongsTo
{
    return $this->belongsTo(MasterLokasi::class, 'mutasi_locations');
}

public function pic(): BelongsTo
{
    return $this->belongsTo(User::class, 'mutasi_pic');
}

    }
