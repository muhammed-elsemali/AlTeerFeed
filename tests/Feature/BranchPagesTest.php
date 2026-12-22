<?php

namespace Tests\Feature;

use Tests\TestCase;

class BranchPagesTest extends TestCase
{
    public function test_maarat_misrin_page_shows_main_factory_details(): void
    {
        $this->get(route('branches.show', 'maarat-misrin'))
            ->assertOk()
            ->assertSee('<title>شركة الطير للأعلاف - معرة مصرين، إدلب | المعمل الرئيسي</title>', false)
            ->assertSee('المعمل الرئيسي')
            ->assertSeeInOrder(['المعمل', 'خط الإنتاج', 'المستودع', 'الشاحنات'])
            ->assertSee('maps.google.com/maps?q=36.0446522,36.6994756', false)
            ->assertSee('من السبت إلى الخميس: من 8 صباحاً حتى 5 مساءً')
            ->assertSee('wa.me/963981731349', false)
            ->assertSee('tel:+905383244780', false)
            ->assertSee('"@context":"https://schema.org","@type":"LocalBusiness"', false)
            ->assertSee('بيع بالجملة')
            ->assertDontSee('خدمة الخلط والجرش');
    }

    public function test_kafr_uwaid_page_shows_mixing_service_and_construction(): void
    {
        $this->get(route('branches.show', 'kafr-uwaid'))
            ->assertOk()
            ->assertSee('أول معمل للشركة — منذ 2013')
            ->assertSee('خدمة الخلط والجرش')
            ->assertSee('البناء مستمر')
            ->assertSee('بيع المحاصيل')
            ->assertSee('maps.google.com/maps?q=35.6446791,36.4469944', false)
            ->assertSee('wa.me/963997957619', false)
            ->assertDontSee('data-wa-toggle', false); // زر الواتساب العائم يفتح عمر مباشرة بدون قائمة اختيار
    }

    public function test_unknown_branch_returns_404(): void
    {
        $this->get('/branches/nowhere')->assertNotFound();
    }
}
