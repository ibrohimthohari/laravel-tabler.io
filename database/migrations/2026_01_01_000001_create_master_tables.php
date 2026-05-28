<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organizations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code', 50)->nullable();
            $table->string('name', 200);
            $table->text('address')->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('logo', 255)->nullable();
            $table->boolean('active')->default(true);
            $table->bigInteger('created_by')->nullable();
            $table->bigInteger('updated_by')->nullable();
            $table->bigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['code']);
            $table->index(['active']);
            $table->index(['created_by']);
            $table->index(['updated_by']);
        });

        Schema::create('levels', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code', 50)->nullable();
            $table->string('name', 100);
            $table->string('level_code', 50)->nullable();
            $table->text('description')->nullable();
            $table->boolean('active')->default(true);
            $table->bigInteger('created_by')->nullable();
            $table->bigInteger('updated_by')->nullable();
            $table->bigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['level_code']);
            $table->index(['active']);
        });

        Schema::create('roles', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name', 100);
            $table->foreignId('level_id')->constrained('levels')->cascadeOnDelete();
            $table->string('guard_name', 100)->default('web');
            $table->boolean('active')->default(true);
            $table->bigInteger('created_by')->nullable();
            $table->bigInteger('updated_by')->nullable();
            $table->bigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['level_id']);
            $table->index(['guard_name']);
            $table->index(['active']);
        });

        Schema::create('permissions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name', 100);
            $table->string('key', 100)->unique();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('role_permissions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('role_id')->constrained('roles')->cascadeOnDelete();
            $table->foreignId('permission_id')->constrained('permissions')->cascadeOnDelete();
            $table->index(['role_id']);
            $table->index(['permission_id']);
        });

        Schema::create('menu', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('parent_id')->nullable();
            $table->string('name', 100);
            $table->string('route', 255)->nullable();
            $table->string('icon', 100)->nullable();
            $table->integer('menu_level')->default(0);
            $table->integer('sort')->default(0);
            $table->string('tree_view', 100)->nullable();
            $table->boolean('active')->default(true);
            $table->bigInteger('created_by')->nullable();
            $table->bigInteger('updated_by')->nullable();
            $table->bigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['parent_id']);
            $table->index(['menu_level']);
            $table->index(['sort']);
            $table->index(['active']);

            $table->foreign('parent_id')->references('id')->on('menu')->onDelete('set null');
        });

        Schema::create('menu_roles', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('role_id')->constrained('roles')->cascadeOnDelete();
            $table->foreignId('menu_id')->constrained('menu')->cascadeOnDelete();

            $table->index(['role_id']);
            $table->index(['menu_id']);
        });

        Schema::create('menu_users', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('user_id');
            $table->foreignId('menu_id')->constrained('menu')->cascadeOnDelete();

            $table->index(['user_id']);
            $table->index(['menu_id']);
        });
        
        Schema::create('languages', function (Blueprint $table) {
            $table->id();
            $table->string('code',50);
            $table->string('name',100);
            $table->boolean('active');
            $table->timestamps();
        });
        
        Schema::create('menu_languages', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('menu_id')->unsigned();
            $table->bigInteger('language_id')->unsigned();
            $table->string('mark',100);
            
            $table->foreign('language_id')->references('id')->on('languages')->onDelete('cascade');
            $table->foreign('menu_id')->references('id')->on('menu')->onDelete('cascade');
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('key', 100)->unique();
            $table->text('value')->nullable();
            $table->string('group', 100)->nullable();
            $table->text('description')->nullable();
            $table->boolean('active')->default(true);
            $table->bigInteger('created_by')->nullable();
            $table->bigInteger('updated_by')->nullable();
            $table->bigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['group']);
            $table->index(['active']);
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('menu_roles');
        Schema::dropIfExists('menu_users');
        Schema::dropIfExists('role_permissions');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('menu');
        Schema::dropIfExists('roles');
        Schema::dropIfExists('levels');
        Schema::dropIfExists('organizations');
        Schema::dropIfExists('languages');
        Schema::dropIfExists('menu_languages');
    }
};
