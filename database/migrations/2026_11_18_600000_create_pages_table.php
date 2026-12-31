<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pages', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('pages')->nullOnDelete();
            // Übersetzbar (JSON je Sprache).
            $table->json('title');
            $table->json('slug');
            $table->json('content')->nullable();
            $table->string('template', 100)->default('default');
            $table->boolean('is_published')->default(false);
            $table->boolean('is_home')->default(false);
            $table->boolean('show_in_menu')->default(false);
            $table->integer('sort')->default(0);
            // Herkunft aus WordPress (Import).
            $table->unsignedBigInteger('wp_id')->nullable()->unique();
            $table->timestamps();

            $table->index(['is_published', 'show_in_menu', 'sort']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
