<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('platform_settings', function (Blueprint $table) {
            $table->string('registration_mail_host')->nullable()->after('registration_email_reply_to');
            $table->unsignedSmallInteger('registration_mail_port')->nullable()->after('registration_mail_host');
            $table->string('registration_mail_username')->nullable()->after('registration_mail_port');
            $table->text('registration_mail_password')->nullable()->after('registration_mail_username');
            $table->string('registration_mail_encryption', 20)->nullable()->after('registration_mail_password');
        });
    }

    public function down(): void
    {
        Schema::table('platform_settings', function (Blueprint $table) {
            $table->dropColumn([
                'registration_mail_host',
                'registration_mail_port',
                'registration_mail_username',
                'registration_mail_password',
                'registration_mail_encryption',
            ]);
        });
    }
};
