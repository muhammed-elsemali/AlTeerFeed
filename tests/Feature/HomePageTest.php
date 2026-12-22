<?php

namespace Tests\Feature;

use App\Models\PriceItem;
use App\Models\Setting;
use App\Models\Testimonial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_shows_all_sections(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('لماذا أعلاف الطير؟')
            ->assertSee('علف الطير حليب')
            ->assertSee('علف أسماك')
            ->assertSee('قريباً')
            ->assertSee('أسعار اليوم')
            ->assertSee('من جبل الزاوية بدأنا')
            ->assertSee('زورونا في فروعنا')
            ->assertSee('هل تريد أن تصبح وكيلاً');
    }

    /**
     * المحتوى يصل ظاهراً من الخادم، لمحركات البحث ولمن يعمل بدون جافاسكريبت.
     */
    public function test_content_is_not_hidden_in_server_html(): void
    {
        $this->get('/')->assertOk()->assertDontSee('is-pending', false);
    }

    public function test_testimonials_section_is_hidden_without_approved_reviews(): void
    {
        Testimonial::factory()->create(['body' => 'رأي لم تتم الموافقة عليه بعد', 'is_approved' => false]);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('ماذا يقول المربون عنا؟')
            ->assertDontSee('رأي لم تتم الموافقة عليه بعد');
    }

    public function test_testimonials_section_shows_approved_reviews(): void
    {
        Testimonial::factory()->create(['body' => 'علف ممتاز وزاد الحليب عندي', 'is_approved' => true]);

        $this->get('/')
            ->assertOk()
            ->assertSee('ماذا يقول المربون عنا؟')
            ->assertSee('علف ممتاز وزاد الحليب عندي');
    }

    public function test_price_table_shows_usd_and_syrian_pound(): void
    {
        PriceItem::factory()->create(['name' => 'علف الطير حليب', 'group' => 'feed', 'usd_per_ton' => 300, 'sort' => 1]);
        Setting::put('exchange_rate', '110');

        $this->get('/')
            ->assertOk()
            ->assertSee('$300')
            ->assertSee('33,000');
    }

    public function test_footer_shows_facebook_link_when_configured(): void
    {
        config(['teer.facebook' => 'https://www.facebook.com/share/14xtrBU7GqU/']);

        $this->get('/')->assertSee('https://www.facebook.com/share/14xtrBU7GqU/', false);
    }
}
