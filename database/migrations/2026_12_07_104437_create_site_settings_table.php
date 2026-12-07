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
        Schema::create('site_settings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('site_name')->default('Terraqua');
            $table->foreignUuid('logo_id')->nullable()->constrained('media_assets')->nullOnDelete();
            $table->string('default_locale', 8)->default('id');
            $table->json('contacts')->nullable();
            $table->json('social_links')->nullable();
            $table->json('footer')->nullable();
            $table->json('seo_defaults')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
