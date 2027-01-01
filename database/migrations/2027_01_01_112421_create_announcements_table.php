<?php

declare(strict_types=1);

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
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('author_id')->constrained('users')->restrictOnDelete();
            $table->string('title', 160);
            $table->text('content');
            $table->date('event_date')->nullable();
            $table->boolean('is_pinned')->default(false);
            $table->date('expires_at')->nullable();
            $table->timestamps();

            $table->index(['is_pinned', 'expires_at', 'created_at'], 'idx_announcements_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};
