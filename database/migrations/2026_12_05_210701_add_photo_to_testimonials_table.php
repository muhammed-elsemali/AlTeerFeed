<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * صورة اختيارية يرفعها المربي مع رأيه، والتقييم بالنجوم يصبح اختيارياً.
     */
    public function up(): void
    {
        Schema::table('testimonials', function (Blueprint $table) {
            $table->string('photo')->nullable()->after('body');
            $table->unsignedTinyInteger('rating')->nullable()->default(null)->change();
        });
    }

    public function down(): void
    {
        Schema::table('testimonials', function (Blueprint $table) {
            $table->dropColumn('photo');
            $table->unsignedTinyInteger('rating')->default(5)->change();
        });
    }
};
