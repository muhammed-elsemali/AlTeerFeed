<?php

namespace Tests\Feature;

use App\Models\PriceItem;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitePagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_header_and_footer_link_opens_without_an_error(): void
    {
        $html = $this->get(route('home'))->assertOk()->getContent();

        preg_match_all('#<(?:header|footer)\b.*?</(?:header|footer)>#s', $html, $blocks);
        preg_match_all('#href="(http://localhost[^"\#]*)"#', implode('', $blocks[0]), $links);

        $paths = collect($links[1])->unique()->map(fn (string $url): string => parse_url($url, PHP_URL_PATH) ?: '/');

        $this->assertGreaterThanOrEqual(10, $paths->count());

        foreach ($paths as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_organization_google_data_is_valid_json(): void
    {
        $html = $this->get(route('home'))->getContent();

        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $blocks);

        $this->assertCount(3, $blocks[1]);
        foreach ($blocks[1] as $json) {
            $data = json_decode(trim($json), true, flags: JSON_THROW_ON_ERROR);
            $this->assertSame('https://schema.org', $data['@context']);
        }
    }

    public function test_about_page_tells_the_story_without_people_names(): void
    {
        $response = $this->get(route('about'))
            ->assertOk()
            ->assertSeeInOrder(['2013', 'أول معمل في كفرعويد', '2020', 'افتتاح فرع معرة مصرين', '2025', 'إعادة بناء معمل كفرعويد'])
            ->assertSeeInOrder(['خبرة', 'جودة', 'ثقة'])
            ->assertSee('data-story-line', false)
            ->assertSee('فريق العمل');

        // محتوى الصفحة نفسها بدون أسماء أشخاص (الفوتر فيه أرقام التواصل)
        $main = str($response->getContent())->between('<main id="main">', '</main>')->toString();
        $this->assertStringNotContainsString('مروان', $main);
        $this->assertStringNotContainsString('فهد', $main);
    }

    public function test_crops_page_shows_crop_cards_with_price_and_order_button(): void
    {
        Setting::put('exchange_rate', '100');
        PriceItem::factory()->create(['name' => 'عدس', 'group' => 'legumes', 'usd_per_ton' => 600]);
        PriceItem::factory()->create(['name' => 'برسيم فرازة', 'group' => 'green', 'usd_per_ton' => null]);
        PriceItem::factory()->create(['name' => 'علف الطير حليب', 'group' => 'feed', 'usd_per_ton' => 350]);

        $this->get(route('crops'))
            ->assertOk()
            ->assertSee('من طن وما فوق')
            ->assertSeeInOrder(['البقوليات', 'عدس', '$600', '60,000', 'الأعلاف الخضراء والبذور', 'برسيم فرازة', 'اتصل بنا'])
            ->assertSee(rawurlencode('السلام عليكم، أريد أن أطلب: عدس'), false)
            ->assertDontSee('<h3 class="crop-card__name">علف الطير حليب</h3>', false)
            ->assertSee(route('prices'));
    }

    public function test_real_photos_load_light_versions_and_lazily_below_the_top(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('images/hero-factory-800.webp 800w', false)
            ->assertSee('fetchpriority="high"', false);

        $this->get(route('products.show', 'fattening'))
            ->assertOk()
            ->assertSeeInOrder(['الأشكال المتوفرة', 'حبيبات علف الطير الحقيقية', 'بيليت خشن'])
            ->assertSee('images/products/pellets-closeup-400.webp 400w', false)
            ->assertSee('loading="lazy"', false);

        $this->get(route('products.show', 'milk'))
            ->assertOk()
            ->assertDontSee('حبيبات علف الطير الحقيقية');

        $this->get(route('branches.show', 'maarat-misrin'))
            ->assertOk()
            ->assertSee('images/branches/maarat-trucks-640.webp 640w', false);
    }

    public function test_real_bag_photos_replace_the_drawing_only_where_a_photo_exists(): void
    {
        $this->get(route('products.show', 'milk'))
            ->assertOk()
            ->assertSee('class="bag-photo bag--lg"', false)
            ->assertSee('images/products/milk-360.webp 360w', false)
            ->assertSee('alt="كيس علف الطير حليب الحقيقي"', false);

        $this->get(route('products.show', 'fattening'))
            ->assertOk()
            ->assertSee('images/products/fattening-720.webp 720w', false)
            ->assertSeeInOrder(['طريقة التصنيع', 'فرز الحبيبات في معملنا'])
            ->assertSee('images/products/pellets-screen-480.webp 480w', false);

        $this->get(route('products.show', 'extra'))
            ->assertOk()
            ->assertSee('class="bag bag--lg"', false)
            ->assertDontSee('bag-photo bag--lg', false)
            ->assertDontSee('فرز الحبيبات في معملنا');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('images/products/milk.jpg', false)
            ->assertSee('class="bag__body"', false);
    }

    public function test_contact_page_has_branches_marwan_accountant_facebook_and_sham_cash(): void
    {
        config(['teer.facebook' => 'https://www.facebook.com/share/14xtrBU7GqU/']);

        $this->get(route('contact'))
            ->assertOk()
            ->assertSeeInOrder(['فرع معرة مصرين', 'فهد', 'أحمد', 'فرع كفرعويد', 'عمر'])
            ->assertSee('maps.google.com/maps?q=36.0446522,36.6994756', false)
            ->assertSee('wa.me/963997957619', false)
            ->assertSee('tel:+905348474780', false)
            ->assertDontSee('wa.me/905348474780', false)
            ->assertSee('المحاسب الرئيسي')
            ->assertSee('tel:+963986922803', false)
            ->assertSee('https://www.facebook.com/share/14xtrBU7GqU/', false)
            ->assertSee('data-pay-open', false);
    }
}
