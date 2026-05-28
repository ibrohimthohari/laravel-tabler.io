<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('menu', function (Blueprint $table) {
            $table->string('code', 100)->nullable()->after('name');
            $table->string('url', 255)->nullable()->after('route');
            $table->string('placement', 50)->default('both')->after('icon')->comment('sidebar, navbar, both');
            $table->boolean('visible')->default(true)->after('active');
            $table->string('permission_key', 100)->nullable()->after('visible');
            $table->string('tree_view', 255)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('menu', function (Blueprint $table) {
            $table->dropColumn(['code', 'url', 'placement', 'visible', 'permission_key']);
        });
    }
};
