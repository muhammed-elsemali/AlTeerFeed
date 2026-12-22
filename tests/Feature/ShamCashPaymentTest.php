<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShamCashPaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_pay_button_and_dialog_appear_on_every_page(): void
    {
        foreach (['/', '/prices'] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('class="pay-btn"', false)
                ->assertSee('ادفع عبر شام كاش')
                ->assertSee('data-pay-dialog', false);
        }
    }

    public function test_dialog_shows_account_details_steps_and_both_branches(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('فهد عبدالعزيز الشمالي')
            ->assertSee('03c846c1d7a748f7216f4e952f8d0faf')
            ->assertSee('images/shamcash-qr-code.jpg', false)
            ->assertSeeInOrder([
                'حوّل المبلغ عبر تطبيق شام كاش.',
                'التقط صورة لإيصال التحويل.',
                'أرسلها لنا على واتساب.',
            ])
            ->assertSee('أرسل الإيصال على واتساب')
            ->assertSee('https://wa.me/963981731349?text=', false)
            ->assertSee('https://wa.me/963997957619?text=', false);
    }

    public function test_payment_note_appears_under_price_tables(): void
    {
        $this->get('/')->assertOk()->assertSee('نقبل الدفع عبر شام كاش');
        $this->get('/prices')->assertOk()->assertSee('نقبل الدفع عبر شام كاش');
    }

    public function test_qr_image_used_on_the_site_exists(): void
    {
        $this->assertFileExists(public_path(config('teer.shamcash.qr')));
    }
}
