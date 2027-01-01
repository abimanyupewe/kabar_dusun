<?php

declare(strict_types=1);

use App\Enums\PostStatus;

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
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('author_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->string('title', 180);
            $table->string('slug', 200)->unique();
            $table->string('excerpt', 300);
            $table->longText('content');
            $table->string('thumbnail_path', 255)->nullable();
            $table->string('status', 20)->default(PostStatus::Draft->value);
            $table->boolean('is_headline')->default(false);
            $table->unsignedInteger('views_count')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'published_at', 'deleted_at'], 'idx_posts_public_feed');
            $table->index(['category_id', 'status', 'published_at'], 'idx_posts_category_feed');
            $table->index(['is_headline', 'status', 'published_at'], 'idx_posts_headline');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
