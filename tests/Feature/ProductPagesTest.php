<?php

namespace Tests\Feature;

use App\Models\PriceItem;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_products_page_groups_products_by_animal(): void
    {
        $this->get(route('products.index'))
            ->assertOk()
            ->assertSeeInOrder(['أبقار وأغنام', 'علف الطير حليب', 'دواجن', 'علف الطير فروج', 'أسماك', 'قريباً'])
            ->assertSee(route('products.show', 'extra'));
    }

    public function test_product_page_has_its_own_google_title(): void
    {
        $this->get(route('products.show', 'milk'))
            ->assertOk()
            ->assertSee('<title>علف الطير حليب - علف أبقار عالي الإدرار | شركة الطير للأعلاف</title>', false)
            ->assertSee('--bag: #2E8B3A', false);
    }

    public function test_unknown_details_show_a_placeholder_instead_of_invented_info(): void
    {
        $this->get(route('products.show', 'milk'))
            ->assertSee('[سيتم إضافة المكونات قريباً]')
            ->assertSee('[سيتم إضافة طريقة الاستخدام والكمية اليومية قريباً]')
            ->assertSee('[سيتم إضافة طريقة التصنيع قريباً]')
            ->assertSee('[سيتم إضافة نسبة البروتين قريباً]');
    }

    public function test_filled_details_replace_the_placeholder(): void
    {
        config(['teer.products.milk.ingredients' => ['مكوّن تجريبي']]);

        $this->get(route('products.show', 'milk'))
            ->assertSee('مكوّن تجريبي')
            ->assertDontSee('[سيتم إضافة المكونات قريباً]');
    }

    public function test_product_page_shows_todays_price_and_order_buttons(): void
    {
        Setting::put('exchange_rate', '11000');
        PriceItem::factory()->create(['name' => 'علف الطير إكسترا', 'group' => 'feed', 'usd_per_ton' => 365.5]);

        $this->get(route('products.show', 'extra'))
            ->assertSee('$365.5')
            ->assertSee('4,020,500')
            ->assertSee(rawurlencode('السلام عليكم، أريد أن أطلب: علف الطير إكسترا'), false)
            ->assertSee('اطلب الآن')
            ->assertSee('data-pay-open', false)
            ->assertSee('منتجات أخرى قد تهمك');
    }

    public function test_product_without_a_price_says_call_us(): void
    {
        PriceItem::factory()->create(['name' => 'علف الطير فروج', 'group' => 'feed', 'usd_per_ton' => null]);

        $this->get(route('products.show', 'broiler'))->assertSee('اتصل بنا');
    }

    public function test_fattening_page_shows_the_three_forms_with_their_own_order_messages(): void
    {
        $this->get(route('products.show', 'fattening'))
            ->assertSeeInOrder(['بيليت خشن', 'بيليت ناعم', 'جرشة'])
            ->assertSee(rawurlencode('السلام عليكم، أريد أن أطلب: علف الطير تسمين - جرشة'), false);
    }

    public function test_unknown_product_returns_404(): void
    {
        $this->get('/products/not-a-product')->assertNotFound();
    }
}
