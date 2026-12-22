{{--
    أوقات الدوام مع شارة "مفتوح الآن" أو "مغلق الآن" حسب توقيت سوريا.
    الشارة تُحسب في السيرفر، ثم يحدّثها site.js كل دقيقة (إذا بقيت الصفحة مفتوحة).
    $hours من config/teer.php ، $compact لعرض مختصر (الفوتر)
--}}
@php
    $now = now(config('teer.timezone'));
    $isOpen = in_array($now->dayOfWeek, $hours['days'], true)
        && $now->format('H:i') >= $hours['open']
        && $now->format('H:i') < $hours['close'];
@endphp
<span @class(['hours', 'hours--compact' => $compact ?? false])>
    <span class="hours__text">
        <span>{{ $hours['text'] }}</span>
        <span class="hours__closed">{{ $hours['closed_text'] }}</span>
    </span>
    <span @class(['open-badge', 'is-open' => $isOpen]) data-open-badge
          data-days="{{ implode(',', $hours['days']) }}" data-open="{{ $hours['open'] }}" data-close="{{ $hours['close'] }}">
        <span class="open-badge__dot" aria-hidden="true"></span>
        <span data-open-label>{{ $isOpen ? 'مفتوح الآن' : 'مغلق الآن' }}</span>
    </span>
</span>
