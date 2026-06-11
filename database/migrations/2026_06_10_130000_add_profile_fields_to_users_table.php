<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('first_name')->nullable()->after('name');
            $table->string('last_name')->nullable()->after('first_name');
            $table->string('phone_number', 20)->nullable()->after('email');
            $table->string('organization')->nullable();
            $table->string('address')->nullable();
            $table->string('state', 100)->nullable();
            $table->string('zip_code', 10)->nullable();
            $table->string('country', 100)->nullable();
            $table->string('language', 10)->nullable()->default('en');
            $table->string('timezone', 10)->nullable()->default('-8');
            $table->string('currency', 20)->nullable()->default('usd');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'first_name', 'last_name', 'phone_number', 'organization',
                'address', 'state', 'zip_code', 'country',
                'language', 'timezone', 'currency',
            ]);
        });
    }
};
