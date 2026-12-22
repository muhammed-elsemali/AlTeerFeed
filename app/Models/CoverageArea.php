<?php

namespace App\Models;

use Database\Factories\CoverageAreaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * منطقة تصلها منتجات الطير داخل محافظة.
 */
class CoverageArea extends Model
{
    /** @use HasFactory<CoverageAreaFactory> */
    use HasFactory;

    protected $fillable = ['governorate_id', 'name', 'sort'];

    /**
     * @return BelongsTo<Governorate, $this>
     */
    public function governorate(): BelongsTo
    {
        return $this->belongsTo(Governorate::class);
    }
}
