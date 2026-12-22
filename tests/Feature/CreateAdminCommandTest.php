<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CreateAdminCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_the_admin_with_the_typed_password(): void
    {
        $this->artisan('teer:admin')
            ->expectsQuestion('اكتب كلمة السر (8 أحرف على الأقل)', 'my-own-pass-1')
            ->expectsQuestion('اكتب كلمة السر مرة ثانية للتأكيد', 'my-own-pass-1')
            ->expectsOutput('تم إنشاء حساب المدير ✓')
            ->assertSuccessful();

        $admin = User::query()->where('email', config('teer.admin_email'))->firstOrFail();
        $this->assertTrue(Hash::check('my-own-pass-1', $admin->password));
        $this->assertNotSame('my-own-pass-1', $admin->password);
    }

    public function test_running_it_again_changes_the_password(): void
    {
        User::factory()->create(['email' => config('teer.admin_email'), 'password' => 'old-password-1']);

        $this->artisan('teer:admin')
            ->expectsQuestion('اكتب كلمة السر (8 أحرف على الأقل)', 'new-password-2')
            ->expectsQuestion('اكتب كلمة السر مرة ثانية للتأكيد', 'new-password-2')
            ->expectsOutput('تم تغيير كلمة السر ✓')
            ->assertSuccessful();

        $this->assertSame(1, User::query()->count());
        $this->assertTrue(Hash::check('new-password-2', User::query()->first()->password));
    }

    public function test_short_password_is_rejected(): void
    {
        $this->artisan('teer:admin')
            ->expectsQuestion('اكتب كلمة السر (8 أحرف على الأقل)', 'short')
            ->assertFailed();

        $this->assertSame(0, User::query()->count());
    }

    public function test_mismatched_confirmation_is_rejected(): void
    {
        $this->artisan('teer:admin')
            ->expectsQuestion('اكتب كلمة السر (8 أحرف على الأقل)', 'first-password')
            ->expectsQuestion('اكتب كلمة السر مرة ثانية للتأكيد', 'other-password')
            ->assertFailed();

        $this->assertSame(0, User::query()->count());
    }
}
