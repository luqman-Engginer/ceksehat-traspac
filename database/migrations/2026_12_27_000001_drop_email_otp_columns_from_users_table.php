<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('users')) {
            if (DB::getDriverName() === 'sqlite') {
                DB::statement('DROP INDEX IF EXISTS "users_pending_email_unique"');
            } else {
                Schema::table('users', function (Blueprint $table) {
                    try {
                        $table->dropUnique('users_pending_email_unique');
                    } catch (\Throwable) {
                        // Abaikan jika index tidak ada
                    }
                });
            }

            Schema::table('users', function (Blueprint $table) {
                foreach ([
                    'email_otp_expires_at',
                    'email_otp_code',
                    'pending_email_expires_at',
                    'pending_email_token',
                    'pending_email',
                ] as $col) {
                    if (Schema::hasColumn('users', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'email_otp_code')) {
                $table->string('email_otp_code', 6)->nullable();
            }
            if (! Schema::hasColumn('users', 'email_otp_expires_at')) {
                $table->timestamp('email_otp_expires_at')->nullable();
            }
            if (! Schema::hasColumn('users', 'pending_email')) {
                $table->string('pending_email')->nullable();
            }
            if (! Schema::hasColumn('users', 'pending_email_token')) {
                $table->string('pending_email_token')->nullable();
            }
            if (! Schema::hasColumn('users', 'pending_email_expires_at')) {
                $table->timestamp('pending_email_expires_at')->nullable();
            }
        });
    }
};
