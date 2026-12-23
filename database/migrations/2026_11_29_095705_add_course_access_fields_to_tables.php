<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->integer('access_days')->default(30)->after('price');
        });

        Schema::table('course_lessons', function (Blueprint $table) {
            $table->string('tryout_file')->nullable()->after('video_url');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('course_password')->nullable()->after('access_token');
            $table->timestamp('access_expires_at')->nullable()->after('paid_at');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('access_days');
        });

        Schema::table('course_lessons', function (Blueprint $table) {
            $table->dropColumn('tryout_file');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['course_password', 'access_expires_at']);
        });
    }
};
