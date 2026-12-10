<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('platform_settings', function (Blueprint $table) {
            $table->boolean('registration_email_enabled')->default(true)->after('registration_grades');
            $table->string('registration_email_subject')->nullable()->after('registration_email_enabled');
            $table->string('registration_email_from_name')->nullable()->after('registration_email_subject');
            $table->string('registration_email_from_address')->nullable()->after('registration_email_from_name');
            $table->string('registration_email_reply_to')->nullable()->after('registration_email_from_address');
            $table->text('registration_email_body')->nullable()->after('registration_email_reply_to');
        });
    }

    public function down(): void
    {
        Schema::table('platform_settings', function (Blueprint $table) {
            $table->dropColumn([
                'registration_email_enabled',
                'registration_email_subject',
                'registration_email_from_name',
                'registration_email_from_address',
                'registration_email_reply_to',
                'registration_email_body',
            ]);
        });
    }
};
