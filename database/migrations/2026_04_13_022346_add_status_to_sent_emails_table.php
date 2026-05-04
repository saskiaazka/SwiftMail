<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sent_emails', function (Blueprint $table) {
            $table->enum('status', ['sent', 'failed'])->default('sent')->after('has_attachment');
            $table->text('fail_reason')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('sent_emails', function (Blueprint $table) {
            $table->dropColumn(['status', 'fail_reason']);
        });
    }
};