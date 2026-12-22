<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

/**
 * ينشئ حساب مدير لوحة التحكم، أو يغيّر كلمة سره إن كان موجوداً.
 * كلمة السر يكتبها المدير بنفسه في Terminal، ولا تُحفظ في أي ملف.
 */
class CreateAdminCommand extends Command
{
    /**
     * @var string
     */
    protected $signature = 'teer:admin';

    /**
     * @var string
     */
    protected $description = 'إنشاء حساب مدير لوحة التحكم أو تغيير كلمة سره';

    public const MIN_PASSWORD_LENGTH = 8;

    public function handle(): int
    {
        $email = config('teer.admin_email');
        $exists = User::query()->where('email', $email)->exists();

        $this->info($exists
            ? 'حساب المدير موجود. اكتب كلمة سر جديدة لتغييرها.'
            : 'سننشئ حساب مدير لوحة التحكم.');
        $this->line('ملاحظة: الأحرف لا تظهر أثناء الكتابة، وهذا طبيعي.');

        $password = (string) $this->secret('اكتب كلمة السر (8 أحرف على الأقل)');

        if (mb_strlen($password) < self::MIN_PASSWORD_LENGTH) {
            $this->error('كلمة السر قصيرة. يجب أن تكون '.self::MIN_PASSWORD_LENGTH.' أحرف على الأقل. لم يتغير شيء.');

            return self::FAILURE;
        }

        $confirmation = (string) $this->secret('اكتب كلمة السر مرة ثانية للتأكيد');

        if (! hash_equals($password, $confirmation)) {
            $this->error('كلمتا السر غير متطابقتين. لم يتغير شيء، جرّب مرة ثانية.');

            return self::FAILURE;
        }

        User::query()->updateOrCreate(
            ['email' => $email],
            ['name' => 'المدير', 'password' => $password], // تُشفَّر تلقائياً قبل الحفظ
        );

        $this->info($exists ? 'تم تغيير كلمة السر ✓' : 'تم إنشاء حساب المدير ✓');
        $this->line('ادخل لوحة التحكم من: '.route('admin.login'));

        return self::SUCCESS;
    }
}
