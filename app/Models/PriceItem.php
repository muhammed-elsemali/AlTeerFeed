<?php

namespace App\Models;

use Database\Factories\PriceItemFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * سطر في جدول "أسعار اليوم": مادة واحدة وسعرها للطن بالدولار.
 */
class PriceItem extends Model
{
    /** @use HasFactory<PriceItemFactory> */
    use HasFactory;

    /**
     * مجموعات الجدول بالترتيب الذي تظهر به.
     *
     * @var array<string, string>
     */
    public const GROUPS = [
        'feed' => 'أعلاف الطير',
        'grains' => 'الحبوب',
        'legumes' => 'البقوليات',
        'meal' => 'الكسب والنخالة',
        'green' => 'الأعلاف الخضراء والبذور',
    ];

    protected $fillable = ['name', 'group', 'usd_per_ton', 'is_active', 'sort'];

    protected function casts(): array
    {
        return [
            'usd_per_ton' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @param  Builder<PriceItem>  $query
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    /**
     * أيقونة مناسبة للمادة حسب اسمها (لبطاقات صفحة تجارة المحاصيل).
     */
    public function iconName(): string
    {
        $byWord = ['ذرة' => 'corn', 'شعير' => 'wheat', 'حنطة' => 'wheat', 'قمح' => 'wheat', 'برسيم' => 'leaf', 'نخالة' => 'sack', 'كسبة' => 'sack'];

        foreach ($byWord as $word => $icon) {
            if (str_contains($this->name, $word)) {
                return $icon;
            }
        }

        return ['grains' => 'wheat', 'legumes' => 'bean', 'meal' => 'sack', 'green' => 'leaf'][$this->group] ?? 'grain';
    }

    public function groupLabel(): string
    {
        return self::GROUPS[$this->group] ?? $this->group;
    }

    /**
     * السعر بالليرة السورية = الدولار × سعر الصرف.
     */
    public function sypPerTon(?float $rate): ?int
    {
        if ($this->usd_per_ton === null || $rate === null) {
            return null;
        }

        return (int) round((float) $this->usd_per_ton * $rate);
    }
}
