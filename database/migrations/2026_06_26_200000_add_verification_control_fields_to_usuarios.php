<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            if (! Schema::hasColumn('usuarios', 'verification_expires_at')) {
                $table->timestamp('verification_expires_at')->nullable()->after('token_verificacion');
            }

            if (! Schema::hasColumn('usuarios', 'verification_attempts')) {
                $table->unsignedTinyInteger('verification_attempts')->default(0)->after('verification_expires_at');
            }

            if (! Schema::hasColumn('usuarios', 'last_verification_sent_at')) {
                $table->timestamp('last_verification_sent_at')->nullable()->after('verification_attempts');
            }
        });
    }

    public function down(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            if (Schema::hasColumn('usuarios', 'last_verification_sent_at')) {
                $table->dropColumn('last_verification_sent_at');
            }

            if (Schema::hasColumn('usuarios', 'verification_attempts')) {
                $table->dropColumn('verification_attempts');
            }

            if (Schema::hasColumn('usuarios', 'verification_expires_at')) {
                $table->dropColumn('verification_expires_at');
            }
        });
    }
};