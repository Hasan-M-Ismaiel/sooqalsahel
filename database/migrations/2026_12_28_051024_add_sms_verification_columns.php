<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('phone_verified_at')->nullable()->after('email_verified_at');
            $table->string('phone_verified_number', 20)->nullable()->after('phone_verified_at');
        });

        Schema::table('email_otps', function (Blueprint $table) {
            $table->string('channel', 10)->default('email')->after('code_hash');
            $table->string('destination', 20)->nullable()->after('channel');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone_verified_at', 'phone_verified_number']);
        });

        Schema::table('email_otps', function (Blueprint $table) {
            $table->dropColumn(['channel', 'destination']);
        });
    }
};
