<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('business_name', 150)->nullable();
            // pending | approved | rejected. Null untuk pengguna biasa.
            $table->string('owner_status', 20)->nullable()->index();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['owner_status']);
            $table->dropColumn(['business_name', 'owner_status']);
        });
    }
};