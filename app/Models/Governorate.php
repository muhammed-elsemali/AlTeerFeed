<?php

namespace App\Models;

use Database\Factories\GovernorateFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * محافظة سورية تصلها منتجات الطير، وفيها مناطق التغطية.
 */
class Governorate extends Model
{
    /** @use HasFactory<GovernorateFactory> */
    use HasFactory;

    /**
     * المحافظات السورية الأربع عشرة (كل واحدة مرسومة على الخريطة).
     *
     * @var list<string>
     */
    public const NAMES = [
        'حلب', 'إدلب', 'حماة', 'حمص', 'دمشق', 'ريف دمشق', 'درعا', 'طرطوس', 'اللاذقية',
        'السويداء', 'القنيطرة', 'دير الزور', 'الرقة', 'الحسكة',
    ];

    protected $fillable = ['name', 'sort'];

    /**
     * @return HasMany<CoverageArea, $this>
     */
    public function areas(): HasMany
    {
        return $this->hasMany(CoverageArea::class)->orderBy('sort')->orderBy('id');
    }

    /**
     * معرّف ثابت للمحافظة في الصفحة (للروابط والخريطة).
     */
    public function anchor(): string
    {
        return 'gov-'.(array_search($this->name, self::NAMES, true) + 1);
    }

    /**
     * العدد مع المعدود بالعربية الصحيحة: "محافظة واحدة"، "محافظتين"، "9 محافظات"، "11 محافظة".
     */
    public static function countPhrase(int $count, string $one = 'محافظة', string $two = 'محافظتين', string $many = 'محافظات'): string
    {
        return match (true) {
            $count === 1 => $one.' واحدة',
            $count === 2 => $two,
            $count >= 3 && $count <= 10 => $count.' '.$many,
            default => $count.' '.$one,
        };
    }
}
