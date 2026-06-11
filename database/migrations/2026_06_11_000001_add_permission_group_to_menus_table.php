<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->string('permission')->nullable()->after('status');
            $table->string('group')->nullable()->after('permission');
            $table->unsignedInteger('order')->default(0)->after('group');
        });
    }

    public function down(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->dropColumn(['permission', 'group', 'order']);
        });
    }
};
