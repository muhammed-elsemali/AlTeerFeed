<?php

namespace Tests\Feature;

use App\Models\PriceItem;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPricesTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['email' => config('teer.admin_email'), 'password' => 'secret-pass-123']);
    }

    public function test_guest_is_sent_to_the_login_page(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get(route('admin.login'))->assertOk()->assertSee('لوحة تحكم الطير')->assertSee('كلمة السر');
    }

    public function test_admin_can_log_in_with_the_right_password(): void
    {
        $this->admin();

        $this->post(route('admin.login'), ['password' => 'secret-pass-123'])
            ->assertRedirect(route('admin.prices'));

        $this->assertAuthenticated();
    }

    public function test_wrong_password_shows_an_arabic_error(): void
    {
        $this->admin();

        $this->from(route('admin.login'))
            ->post(route('admin.login'), ['password' => 'wrong-password'])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors(['password' => 'كلمة السر غير صحيحة.']);

        $this->assertGuest();
    }

    public function test_admin_sees_rate_and_every_item(): void
    {
        PriceItem::factory()->create(['name' => 'ذرة بيضاء', 'group' => 'grains']);

        $this->actingAs($this->admin())
            ->get(route('admin.prices'))
            ->assertOk()
            ->assertSee('سعر صرف الدولار')
            ->assertSee('ذرة بيضاء')
            ->assertSee('حفظ الأسعار');
    }

    public function test_saving_updates_prices_rate_visibility_and_last_update(): void
    {
        $corn = PriceItem::factory()->create(['name' => 'ذرة بيضاء', 'usd_per_ton' => null]);
        $lentils = PriceItem::factory()->create(['name' => 'عدس', 'group' => 'legumes', 'usd_per_ton' => 500]);

        $this->actingAs($this->admin())
            ->put(route('admin.prices.update'), [
                'exchange_rate' => '١١٠٠٠', // أرقام عربية من كيبورد الهاتف
                'items' => [
                    $corn->id => ['usd_per_ton' => '٣٢٥٫٥', 'is_active' => '1'],
                    $lentils->id => ['usd_per_ton' => '', 'is_active' => '0'],
                ],
            ])
            ->assertRedirect(route('admin.prices'))
            ->assertSessionHas('status');

        $this->assertSame('11000', Setting::get('exchange_rate'));
        $this->assertNotNull(Setting::get('prices_updated_at'));
        $this->assertSame('325.50', $corn->fresh()->usd_per_ton);
        $this->assertNull($lentils->fresh()->usd_per_ton);
        $this->assertFalse($lentils->fresh()->is_active);

        $this->get(route('prices'))
            ->assertSee('ذرة بيضاء')
            ->assertSee('$325.5')
            ->assertSee('3,580,500')
            ->assertDontSee('<th scope="row">عدس</th>', false);
    }

    public function test_invalid_price_names_the_item_in_arabic(): void
    {
        $corn = PriceItem::factory()->create(['name' => 'ذرة بيضاء']);

        $this->actingAs($this->admin())
            ->from(route('admin.prices'))
            ->put(route('admin.prices.update'), [
                'exchange_rate' => '11000',
                'items' => [$corn->id => ['usd_per_ton' => 'abc', 'is_active' => '1']],
            ])
            ->assertSessionHasErrors(["items.{$corn->id}.usd_per_ton" => 'يجب أن يكون سعر ذرة بيضاء رقماً.']);
    }

    public function test_admin_can_add_a_new_item(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.prices.store'), ['name' => 'ذرة أوكراني', 'group' => 'grains', 'usd_per_ton' => '310'])
            ->assertRedirect(route('admin.prices'));

        $this->assertDatabaseHas('price_items', ['name' => 'ذرة أوكراني', 'group' => 'grains', 'is_active' => true]);
        $this->get(route('prices'))->assertSee('ذرة أوكراني');
    }

    public function test_guest_cannot_change_prices(): void
    {
        $corn = PriceItem::factory()->create(['usd_per_ton' => 300]);

        $this->put(route('admin.prices.update'), [
            'exchange_rate' => '1',
            'items' => [$corn->id => ['usd_per_ton' => '1', 'is_active' => '1']],
        ])->assertRedirect(route('admin.login'));

        $this->assertSame('300.00', $corn->fresh()->usd_per_ton);
    }

    public function test_public_prices_page_shows_contact_us_without_a_price_and_order_buttons(): void
    {
        PriceItem::factory()->create(['name' => 'فول', 'group' => 'legumes', 'usd_per_ton' => null]);

        $this->get(route('prices'))
            ->assertOk()
            ->assertSee('البقوليات')
            ->assertSee('اتصل بنا')
            ->assertSee(rawurlencode('السلام عليكم، أريد أن أطلب: فول'), false)
            ->assertSee('أقرب مركز')
            ->assertSee('نقبل الدفع عبر شام كاش');
    }
}
