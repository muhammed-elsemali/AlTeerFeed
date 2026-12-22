<?php

namespace App\Models;

use Database\Factories\SettingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * إعدادات بسيطة (مفتاح ← قيمة)، مثل سعر صرف الدولار ووقت آخر تحديث للأسعار.
 */
class Setting extends Model
{
    /** @use HasFactory<SettingFactory> */
    use HasFactory;

    protected $fillable = ['key', 'value'];

    public static function get(string $key, ?string $default = null): ?string
    {
        return static::query()->where('key', $key)->value('value') ?? $default;
    }

    public static function put(string $key, ?string $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
    }

    /**
     * سعر صرف الدولار بالليرة السورية، أو null إن لم يُكتب بعد.
     */
    public static function exchangeRate(): ?float
    {
        $rate = static::get('exchange_rate');

        return $rate !== null && (float) $rate > 0 ? (float) $rate : null;
    }

    /**
     * وقت آخر تحديث للأسعار بتوقيت سوريا، مثل: الجمعة 5 كانون الأول 2026 — 6:30 م
     */
    public static function pricesUpdatedLabel(): ?string
    {
        $iso = static::get('prices_updated_at');

        if (! $iso) {
            return null;
        }

        $date = Carbon::parse($iso)->timezone('Asia/Damascus')->locale('ar_SY');

        return $date->translatedFormat('l j F Y').' — '.$date->format('g:i').' '.($date->hour < 12 ? 'ص' : 'م');
    }
}
