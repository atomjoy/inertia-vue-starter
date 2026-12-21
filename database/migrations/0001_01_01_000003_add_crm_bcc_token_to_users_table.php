<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('crm_bcc_token', 32)->unique()->nullable();
            $table->string('imap_host')->nullable();
            $table->string('imap_password')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('crm_bcc_token');
            $table->dropColumn('imap_host');
            $table->dropColumn('imap_password');
        });
    }
};
