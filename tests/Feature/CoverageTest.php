<?php

namespace Tests\Feature;

use App\Models\CoverageArea;
use App\Models\Governorate;
use App\Models\User;
use Database\Seeders\CoverageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CoverageTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['email' => config('teer.admin_email')]);
    }

    public function test_page_title_counts_governorates_from_the_list(): void
    {
        $this->seed(CoverageSeeder::class);

        $this->get(route('coverage'))
            ->assertOk()
            ->assertSee('منتجات الطير في 9 محافظات سورية')
            ->assertSeeInOrder(['حلب', '6 مناطق', 'إدلب', '12 منطقة'])
            ->assertSee('كن وكيلاً لنا');
    }

    public function test_covered_governorates_are_blue_links_on_the_map_and_others_are_not(): void
    {
        $idlib = Governorate::factory()->create(['name' => 'إدلب']);
        CoverageArea::factory()->for($idlib)->create(['name' => 'سراقب']);

        $html = $this->get(route('coverage'))->getContent();

        $this->assertStringContainsString('class="syria-map__region is-covered" data-gov-link="'.$idlib->anchor().'"', $html);
        $this->assertStringContainsString('<path class="syria-map__region"', $html);
        $this->assertSame(1, substr_count($html, 'data-gov-link='));
    }

    public function test_each_area_opens_whatsapp_with_the_ready_message(): void
    {
        $hama = Governorate::factory()->create(['name' => 'حماة']);
        CoverageArea::factory()->for($hama)->create(['name' => 'قلعة المضيق']);

        $this->get(route('coverage'))
            ->assertSee('data-order="مرحباً، أنا من منطقة قلعة المضيق في محافظة حماة. أين أقرب مركز لأعلاف الطير؟"', false)
            ->assertSee('data-order="مرحباً، أنا من محافظة حماة. أين أقرب مركز لأعلاف الطير؟"', false)
            ->assertSee('أين أقرب مركز لي؟')
            ->assertSee('منطقة واحدة')
            // الزبون يختار فهد أو عمر من قائمة الواتساب
            ->assertSee('فهد — فرع معرة مصرين')
            ->assertSee('عمر — فرع كفرعويد');
    }

    public function test_message_does_not_repeat_the_word_area_or_the_governorate_name(): void
    {
        $aleppo = Governorate::factory()->create(['name' => 'حلب']);
        CoverageArea::factory()->for($aleppo)->create(['name' => 'منطقة الباب']);
        $damascus = Governorate::factory()->create(['name' => 'دمشق']);
        CoverageArea::factory()->for($damascus)->create(['name' => 'دمشق']);

        $this->get(route('coverage'))
            ->assertSee('data-order="مرحباً، أنا من منطقة الباب في محافظة حلب. أين أقرب مركز لأعلاف الطير؟"', false)
            ->assertSee('data-order="مرحباً، أنا من محافظة دمشق. أين أقرب مركز لأعلاف الطير؟"', false)
            ->assertDontSee('منطقة منطقة')
            ->assertDontSee('منطقة دمشق في محافظة دمشق');
    }

    public function test_governorate_without_areas_is_not_listed(): void
    {
        Governorate::factory()->create(['name' => 'الرقة']);

        $this->get(route('coverage'))
            ->assertDontSee('data-gov-link', false)
            ->assertSee('قائمة مناطق التغطية قيد التحديث');
    }

    public function test_old_centers_link_redirects(): void
    {
        $this->get('/centers')->assertRedirect('/coverage')->assertStatus(301);
    }

    public function test_home_and_navigation_use_the_new_name_and_count(): void
    {
        $this->seed(CoverageSeeder::class);

        $this->get(route('home'))
            ->assertSee('متوفرون في 9 محافظات سورية')
            ->assertSee('مناطق تغطيتنا')
            ->assertDontSee('>مراكزنا<', false);
    }

    /**
     * @return array<string, array{int, string}>
     */
    public static function arabicCounts(): array
    {
        return [
            'one' => [1, 'محافظة واحدة'],
            'two' => [2, 'محافظتين'],
            'nine' => [9, '9 محافظات'],
            'eleven' => [11, '11 محافظة'],
        ];
    }

    #[DataProvider('arabicCounts')]
    public function test_count_phrase_uses_correct_arabic(int $count, string $expected): void
    {
        $this->assertSame($expected, Governorate::countPhrase($count));
    }

    public function test_admin_adds_a_governorate_and_an_area(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.coverage.governorates.store'), ['name' => 'درعا'])
            ->assertSessionHas('status');

        $daraa = Governorate::query()->where('name', 'درعا')->firstOrFail();

        $this->post(route('admin.coverage.areas.store', $daraa), ['name' => '  درعا وريفها '])
            ->assertRedirect(route('admin.coverage').'#'.$daraa->anchor());

        $this->assertSame(['درعا وريفها'], $daraa->areas()->pluck('name')->all());
    }

    public function test_admin_cannot_add_a_governorate_outside_syria_or_twice(): void
    {
        Governorate::factory()->create(['name' => 'حمص']);

        $this->actingAs($this->admin())->post(route('admin.coverage.governorates.store'), ['name' => 'بيروت'])->assertSessionHasErrors('name');
        $this->post(route('admin.coverage.governorates.store'), ['name' => 'حمص'])->assertSessionHasErrors(['name' => 'هذه المحافظة موجودة في القائمة.']);

        $this->assertSame(1, Governorate::query()->count());
    }

    public function test_admin_renames_an_area_and_duplicates_are_rejected(): void
    {
        $governorate = Governorate::factory()->create(['name' => 'طرطوس']);
        $area = CoverageArea::factory()->for($governorate)->create(['name' => 'طرطوس']);
        CoverageArea::factory()->for($governorate)->create(['name' => 'القمصية']);

        $this->actingAs($this->admin())
            ->patch(route('admin.coverage.areas.update', $area), ['name' => 'طرطوس المدينة'])
            ->assertSessionHas('status', 'تم حفظ التعديل ✓');
        $this->assertSame('طرطوس المدينة', $area->fresh()->name);

        $this->patch(route('admin.coverage.areas.update', $area), ['name' => 'القمصية'])
            ->assertSessionHasErrorsIn('area'.$area->id, ['name' => 'هذه المنطقة موجودة في محافظة طرطوس.']);
    }

    public function test_admin_deletes_an_area_and_a_governorate_with_its_areas(): void
    {
        $governorate = Governorate::factory()->create(['name' => 'اللاذقية']);
        [$first, $second] = CoverageArea::factory()->for($governorate)->count(2)->create();

        $this->actingAs($this->admin())->delete(route('admin.coverage.areas.destroy', $first));
        $this->assertModelMissing($first);

        $this->delete(route('admin.coverage.governorates.destroy', $governorate));
        $this->assertModelMissing($governorate);
        $this->assertModelMissing($second);
    }

    public function test_admin_page_lists_governorates_and_areas(): void
    {
        $this->seed(CoverageSeeder::class);

        $this->actingAs($this->admin())
            ->get(route('admin.coverage'))
            ->assertOk()
            ->assertSee('إضافة محافظة')
            ->assertSeeInOrder(['حلب', 'حلب المدينة', 'إدلب', 'سراقب'])
            ->assertSee('<option value="الرقة"', false)
            ->assertDontSee('<option value="حلب"', false);
    }

    public function test_guest_cannot_manage_coverage(): void
    {
        $governorate = Governorate::factory()->create();

        $this->get(route('admin.coverage'))->assertRedirect(route('admin.login'));
        $this->post(route('admin.coverage.areas.store', $governorate), ['name' => 'x'])->assertRedirect(route('admin.login'));
        $this->delete(route('admin.coverage.governorates.destroy', $governorate))->assertRedirect(route('admin.login'));

        $this->assertModelExists($governorate);
        $this->assertSame(0, CoverageArea::query()->count());
    }
}
