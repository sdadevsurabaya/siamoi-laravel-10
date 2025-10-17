<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DataAset extends Model
{
    use HasFactory;
    protected $table   = 'data_aset';
    public $timestamps = false;
    protected $guarded = ['id'];

    public function attachments(): HasMany
    {
        return $this->hasMany(AttachmentsDataAset::class, 'id_data_aset');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(TransNotes::class, 'id_data_aset');
    }

    public function services(): HasMany
    {
        return $this->hasMany(TransServices::class, 'id_data_aset');
    }

    public function finance(): HasMany
    {
        return $this->hasMany(TransFinance::class, 'id_data_aset');
    }

    public function histories(): HasMany
    {
        return $this->hasMany(AsetHistory::class, 'id_data_aset');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(ScheduleAset::class, 'id_data_aset');
    }

    public function mutasi(): HasMany
    {
        return $this->hasMany(TransMutasi::class, 'mutasi_id_data_aset');
    }

    public function lokasi(): BelongsTo
    {
        return $this->belongsTo(MasterLokasi::class, 'id_lokasi');
    }

    public function merek(): BelongsTo
    {
        return $this->belongsTo(MasterMerek::class, 'id_merek');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(MasterStatus::class, 'id_status');
    }

    public function groupJenisAset()
    {return $this->belongsTo(GroupJenisAset::class, 'id_group_jenis_aset');}
    public function company()
    {return $this->belongsTo(MasterCompany::class, 'id_company');}

    public function finances()
    {return $this->hasMany(TransFinance::class, 'id_data_aset');}

    public function parts()
    {return $this->hasMany(DataPartsAset::class, 'id_data_aset');}

}
