<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TransFinance extends Model
{
    use HasFactory;
    protected $table   = 'trans_finance';
    public $timestamps = false;
    protected $guarded = ['id'];

    public function asset(): BelongsTo
    {
        return $this->belongsTo(DataAset::class, 'id_data_aset');
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(MasterVendor::class, 'id_vendor');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(AttachmentsFinance::class, 'id_trans_finance');
    }

}
