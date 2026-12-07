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
        Schema::create('products', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('species')->nullable();
            $table->string('origin')->nullable();
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['status', 'sort_order']);
        });

        Schema::create('product_translations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('locale', 8);
            $table->string('name');
            $table->string('slug');
            $table->text('description')->nullable();
            $table->json('specifications')->nullable();
            $table->string('size_note')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->timestamps();

            $table->unique(['product_id', 'locale']);
            $table->unique(['locale', 'slug']);
            $table->index(['status', 'locale']);
        });

        Schema::create('news_categories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('slug')->unique();
            $table->string('name_id');
            $table->string('name_en')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('news_tags', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('slug')->unique();
            $table->string('name_id');
            $table->string('name_en')->nullable();
            $table->timestamps();
        });

        Schema::create('news_articles', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignUuid('cover_id')->nullable()->constrained('media_assets')->nullOnDelete();
            $table->foreignUuid('category_id')->nullable()->constrained('news_categories')->nullOnDelete();
            $table->boolean('featured')->default(false);
            $table->boolean('is_official')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->timestamps();

            $table->index(['status', 'published_at']);
            $table->index(['featured', 'status']);
        });

        Schema::create('news_translations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('article_id')->constrained('news_articles')->cascadeOnDelete();
            $table->string('locale', 8);
            $table->string('slug');
            $table->string('title');
            $table->text('excerpt')->nullable();
            $table->longText('content');
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamps();

            $table->unique(['article_id', 'locale']);
            $table->unique(['locale', 'slug']);
            $table->index(['status', 'locale']);
        });

        Schema::create('news_article_tag', function (Blueprint $table) {
            $table->foreignUuid('article_id')->constrained('news_articles')->cascadeOnDelete();
            $table->foreignUuid('tag_id')->constrained('news_tags')->cascadeOnDelete();
            $table->primary(['article_id', 'tag_id']);
        });

        Schema::create('gallery_albums', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('cover_id')->nullable()->constrained('media_assets')->nullOnDelete();
            $table->unsignedInteger('sort_order')->default(0);
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->timestamps();

            $table->index(['status', 'sort_order']);
        });

        Schema::create('gallery_album_translations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('album_id')->constrained('gallery_albums')->cascadeOnDelete();
            $table->string('locale', 8);
            $table->string('title');
            $table->string('slug');
            $table->text('description')->nullable();
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->timestamps();

            $table->unique(['album_id', 'locale']);
            $table->unique(['locale', 'slug']);
        });

        Schema::table('gallery_items', function (Blueprint $table) {
            $table->foreignUuid('album_id')->nullable()->after('id')->constrained('gallery_albums')->nullOnDelete();
        });

        Schema::create('farming_steps', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('media_id')->nullable()->constrained('media_assets')->nullOnDelete();
            $table->unsignedInteger('sort_order')->default(0);
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->timestamps();

            $table->index(['status', 'sort_order']);
        });

        Schema::create('farming_step_translations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('step_id')->constrained('farming_steps')->cascadeOnDelete();
            $table->string('locale', 8);
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->timestamps();

            $table->unique(['step_id', 'locale']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gallery_items', function (Blueprint $table) {
            $table->dropConstrainedForeignId('album_id');
        });

        Schema::dropIfExists('farming_step_translations');
        Schema::dropIfExists('farming_steps');
        Schema::dropIfExists('gallery_album_translations');
        Schema::dropIfExists('gallery_albums');
        Schema::dropIfExists('news_article_tag');
        Schema::dropIfExists('news_translations');
        Schema::dropIfExists('news_articles');
        Schema::dropIfExists('news_tags');
        Schema::dropIfExists('news_categories');
        Schema::dropIfExists('product_translations');
        Schema::dropIfExists('products');
    }
};
