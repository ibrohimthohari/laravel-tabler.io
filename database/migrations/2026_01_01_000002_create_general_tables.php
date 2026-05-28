<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attachments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('attachable_type', 255);
            $table->bigInteger('attachable_id');
            $table->string('file_name', 255);
            $table->string('path', 255);
            $table->string('mime_type', 100)->nullable();
            $table->bigInteger('size')->default(0);
            $table->bigInteger('created_by')->nullable();

            $table->index(['attachable_type', 'attachable_id']);
            $table->index(['created_by']);
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('type', 255);
            $table->string('notifiable_type', 255);
            $table->bigInteger('notifiable_id');
            $table->json('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamp('created_at')->nullable();

            $table->index(['notifiable_type', 'notifiable_id']);
            $table->index(['read_at']);
        });

        Schema::create('comments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('commentable_type', 255);
            $table->bigInteger('commentable_id');
            $table->bigInteger('user_id');
            $table->text('body');
            $table->timestamps();

            $table->index(['commentable_type', 'commentable_id']);
            $table->index(['user_id']);
        });

        Schema::create('tags', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name', 100);
            $table->string('slug', 100)->nullable();
            $table->boolean('active')->default(true);
            $table->bigInteger('created_by')->nullable();
            $table->bigInteger('updated_by')->nullable();
            $table->bigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['slug']);
            $table->index(['active']);
        });

        Schema::create('taggables', function (Blueprint $table) {
            $table->foreignId('tag_id')->constrained('tags')->cascadeOnDelete();
            $table->string('taggable_type', 255);
            $table->bigInteger('taggable_id');

            $table->index(['tag_id']);
            $table->index(['taggable_type', 'taggable_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('taggables');
        Schema::dropIfExists('tags');
        Schema::dropIfExists('comments');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('attachments');
    }
};
