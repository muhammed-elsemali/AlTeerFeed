<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class OpeningHoursTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    /**
     * @return array<string, array{0: string, 1: string}>
     */
    public static function syriaTimes(): array
    {
        return [
            'saturday morning' => ['2026-12-05 10:00', 'مفتوح الآن'],
            'thursday just before closing' => ['2026-12-10 16:59', 'مفتوح الآن'],
            'sunday at opening' => ['2026-12-06 08:00', 'مفتوح الآن'],
            'sunday before opening' => ['2026-12-06 07:59', 'مغلق الآن'],
            'monday at closing' => ['2026-12-07 17:00', 'مغلق الآن'],
            'friday is a holiday' => ['2026-12-11 11:00', 'مغلق الآن'],
        ];
    }

    #[DataProvider('syriaTimes')]
    public function test_badge_follows_syria_time(string $syriaTime, string $expected): void
    {
        Carbon::setTestNow(Carbon::parse($syriaTime, 'Asia/Damascus'));

        $this->get(route('branches.show', 'maarat-misrin'))
            ->assertSee('<span data-open-label>'.$expected.'</span>', false);
    }

    public function test_server_clock_timezone_does_not_matter(): void
    {
        // الساعة 6 صباحاً بتوقيت غرينتش = 9 صباحاً في سوريا يوم السبت: مفتوح
        Carbon::setTestNow(Carbon::parse('2026-12-05 06:00', 'UTC'));

        $this->get(route('contact'))->assertSee('<span data-open-label>مفتوح الآن</span>', false);
    }

    public function test_hours_show_on_branch_contact_and_footer(): void
    {
        $hours = 'من السبت إلى الخميس: من 8 صباحاً حتى 5 مساءً';

        $this->get(route('branches.show', 'kafr-uwaid'))
            ->assertSee($hours)
            ->assertSee('الجمعة: عطلة')
            ->assertDontSee('[سيتم إضافة أوقات الدوام قريباً]');

        $contact = $this->get(route('contact'))->getContent();
        $this->assertSame(4, substr_count($contact, $hours)); // فرعان في الصفحة + فرعان في الفوتر

        $this->get(route('home'))->assertSee($hours);
    }

    public function test_google_data_has_opening_hours_for_both_branches(): void
    {
        $html = $this->get(route('home'))->getContent();

        $this->assertSame(2, substr_count($html, '"@type":"LocalBusiness"'));
        $this->assertStringContainsString(
            '"openingHoursSpecification":[{"@type":"OpeningHoursSpecification","dayOfWeek":["Saturday","Sunday","Monday","Tuesday","Wednesday","Thursday"],"opens":"08:00","closes":"17:00"}]',
            $html
        );
    }
}
