<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('pin_hash')->nullable()->after('password');
            $table->timestamp('last_login_at')->nullable()->after('remember_token');
        });

        Schema::table('businesses', function (Blueprint $table) {
            $table->string('team_code', 12)->nullable()->unique()->after('slug');
        });

        Schema::table('redemptions', function (Blueprint $table) {
            $table->foreignId('redeemed_by')->nullable()->after('business_id')
                ->constrained('users')->nullOnDelete();
        });

        DB::table('businesses')->whereNull('team_code')->orderBy('id')->each(function ($business) {
            do {
                $code = Str::upper(Str::random(6));
            } while (DB::table('businesses')->where('team_code', $code)->exists());

            DB::table('businesses')->where('id', $business->id)->update(['team_code' => $code]);
        });
    }

    public function down(): void
    {
        Schema::table('redemptions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('redeemed_by');
        });

        Schema::table('businesses', function (Blueprint $table) {
            $table->dropUnique(['team_code']);
            $table->dropColumn('team_code');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['pin_hash', 'last_login_at']);
        });
    }
};
