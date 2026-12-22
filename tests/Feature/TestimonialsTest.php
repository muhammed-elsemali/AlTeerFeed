<?php

namespace Tests\Feature;

use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TestimonialsTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['email' => config('teer.admin_email')]);
    }

    public function test_empty_page_invites_the_first_review(): void
    {
        $this->get(route('testimonials.index'))
            ->assertOk()
            ->assertSee('كن أول من يشاركنا تجربته مع أعلاف الطير')
            ->assertSee('enctype="multipart/form-data"', false);
    }

    public function test_breeder_sends_a_review_with_a_photo_and_it_waits_for_approval(): void
    {
        Storage::fake('public');

        $this->post(route('testimonials.store'), [
            'name' => 'أبو أحمد',
            'location' => 'سراقب',
            'body' => 'جربت علف الطير حليب وكانت النتيجة ممتازة.',
            'photo' => UploadedFile::fake()->image('cows.jpg', 800, 600),
        ])->assertRedirect(route('testimonials.index').'#share')->assertSessionHas('status');

        $testimonial = Testimonial::query()->firstOrFail();
        $this->assertFalse($testimonial->is_approved);
        $this->assertNull($testimonial->rating);
        Storage::disk('public')->assertExists($testimonial->photo);

        $this->get(route('testimonials.index'))->assertDontSee('جربت علف الطير حليب');
        $this->get(route('home'))->assertDontSee('جربت علف الطير حليب');
    }

    public function test_non_image_upload_is_rejected_in_arabic(): void
    {
        Storage::fake('public');

        $this->post(route('testimonials.store'), [
            'name' => 'أبو أحمد', 'location' => 'سراقب', 'body' => 'رأي طويل بما يكفي للاختبار.',
            'photo' => UploadedFile::fake()->create('virus.php', 10, 'application/x-php'),
        ])->assertSessionHasErrors(['photo' => 'الملف يجب أن يكون صورة.']);

        $this->assertSame(0, Testimonial::query()->count());
    }

    public function test_bots_filling_the_hidden_field_are_rejected(): void
    {
        $this->post(route('testimonials.store'), [
            'name' => 'bot', 'location' => 'x', 'body' => 'spam spam spam spam', 'website' => 'http://spam.test',
        ])->assertSessionHasErrors('website');

        $this->assertSame(0, Testimonial::query()->count());
    }

    public function test_admin_approves_a_review_and_it_appears_without_invented_stars(): void
    {
        $testimonial = Testimonial::factory()->create(['body' => 'علف ممتاز والحليب زاد.', 'rating' => null]);

        $this->actingAs($this->admin())
            ->get(route('admin.testimonials'))
            ->assertSee('ينتظر موافقتك')
            ->assertSee('أظهر في الموقع');

        $this->patch(route('admin.testimonials.toggle', $testimonial))
            ->assertRedirect(route('admin.testimonials'));

        $this->get(route('testimonials.index'))
            ->assertSee('علف ممتاز والحليب زاد.')
            ->assertDontSee('review__stars', false)
            ->assertDontSee('كن أول من يشاركنا');
    }

    public function test_deleting_a_review_deletes_its_photo(): void
    {
        Storage::fake('public');
        $path = UploadedFile::fake()->image('a.jpg')->store('testimonials', 'public');
        $testimonial = Testimonial::factory()->create(['photo' => $path]);

        $this->actingAs($this->admin())->delete(route('admin.testimonials.destroy', $testimonial));

        $this->assertModelMissing($testimonial);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_guest_cannot_approve_reviews(): void
    {
        $testimonial = Testimonial::factory()->create();

        $this->patch(route('admin.testimonials.toggle', $testimonial))->assertRedirect(route('admin.login'));
        $this->assertFalse($testimonial->fresh()->is_approved);
    }
}
