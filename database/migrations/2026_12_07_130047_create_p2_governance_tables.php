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
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 80);
            $table->string('entity_type')->nullable();
            $table->uuid('entity_id')->nullable();
            $table->text('summary')->nullable();
            $table->string('request_id', 64)->nullable();
            $table->timestamps();

            $table->index(['created_at']);
            $table->index(['entity_type', 'entity_id']);
        });

        Schema::create('content_revisions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('entity_type');
            $table->uuid('entity_id');
            $table->string('locale', 8);
            $table->unsignedInteger('revision_number');
            $table->json('content_snapshot');
            $table->enum('status', ['draft', 'review', 'approved', 'rejected', 'published'])->default('review');
            $table->foreignUuid('submitted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignUuid('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('decision_at')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();

            $table->unique(['entity_type', 'entity_id', 'locale', 'revision_number'], 'content_revisions_unique');
            $table->index(['status', 'created_at']);
        });

        Schema::create('service_attachments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('entity_type');
            $table->uuid('entity_id');
            $table->foreignUuid('media_asset_id')->constrained('media_assets')->cascadeOnDelete();
            $table->timestamps();

            $table->index(['entity_type', 'entity_id']);
        });

        Schema::create('documents', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('title');
            $table->string('category')->nullable();
            $table->foreignUuid('media_asset_id')->nullable()->constrained('media_assets')->nullOnDelete();
            $table->string('file_path')->nullable();
            $table->string('original_name')->nullable();
            $table->unsignedBigInteger('size_bytes')->default(0);
            $table->string('version', 32)->default('1.0');
            $table->date('effective_date')->nullable();
            $table->enum('status', ['draft', 'review', 'approved', 'published', 'revoked'])->default('draft');
            $table->foreignUuid('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'published_at']);
        });

        Schema::create('sla_policies', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('category');
            $table->unsignedInteger('response_hours')->default(24);
            $table->unsignedInteger('resolution_hours')->default(168);
            $table->string('calendar', 32)->default('service');
            $table->boolean('active')->default(true);
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();

            $table->index(['category', 'active']);
        });

        Schema::create('complaints', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('ticket_number')->unique();
            $table->string('access_token_hash');
            $table->string('category');
            $table->string('location');
            $table->date('occurred_on')->nullable();
            $table->text('description');
            $table->boolean('anonymous')->default(false);
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->enum('status', [
                'new', 'verification', 'needs_information', 'assigned', 'in_progress',
                'response_review', 'resolved', 'closed',
            ])->default('new');
            $table->foreignUuid('assignee_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('first_response_due_at')->nullable();
            $table->timestamp('resolution_due_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->string('privacy_version', 32);
            $table->timestamp('consent_at');
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index(['assignee_id', 'status']);
        });

        Schema::create('complaint_events', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('complaint_id')->constrained('complaints')->cascadeOnDelete();
            $table->foreignUuid('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('from_status')->nullable();
            $table->string('to_status');
            $table->text('internal_note')->nullable();
            $table->text('public_response')->nullable();
            $table->timestamp('response_approved_at')->nullable();
            $table->timestamps();

            $table->index(['complaint_id', 'created_at']);
        });

        Schema::create('vacancies', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('department');
            $table->string('location');
            $table->string('employment_type');
            $table->date('open_at');
            $table->date('close_at')->nullable();
            $table->enum('status', ['draft', 'published', 'closed'])->default('draft');
            $table->foreignUuid('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['status', 'close_at']);
        });

        Schema::create('vacancy_translations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('vacancy_id')->constrained('vacancies')->cascadeOnDelete();
            $table->string('locale', 8);
            $table->string('slug');
            $table->string('title');
            $table->text('summary')->nullable();
            $table->text('qualifications')->nullable();
            $table->text('responsibilities')->nullable();
            $table->text('instructions')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->timestamps();

            $table->unique(['vacancy_id', 'locale']);
            $table->unique(['locale', 'slug']);
        });

        Schema::create('applications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('vacancy_id')->constrained('vacancies')->cascadeOnDelete();
            $table->string('reference')->unique();
            $table->string('full_name');
            $table->string('email');
            $table->string('phone');
            $table->string('domicile')->nullable();
            $table->text('experience')->nullable();
            $table->foreignUuid('cv_asset_id')->nullable()->constrained('media_assets')->nullOnDelete();
            $table->text('cover_letter')->nullable();
            $table->enum('status', ['received', 'screening', 'selection', 'offered', 'hired', 'rejected', 'withdrawn'])->default('received');
            $table->string('privacy_version', 32);
            $table->timestamp('consent_at');
            $table->timestamp('received_at');
            $table->timestamps();

            $table->index(['vacancy_id', 'status', 'created_at']);
        });

        Schema::create('application_events', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('application_id')->constrained('applications')->cascadeOnDelete();
            $table->foreignUuid('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('from_status')->nullable();
            $table->string('to_status');
            $table->text('note')->nullable();
            $table->timestamps();

            $table->index(['application_id', 'created_at']);
        });

        Schema::create('inquiry_events', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('inquiry_id')->constrained('inquiries')->cascadeOnDelete();
            $table->foreignUuid('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('type', 40);
            $table->string('from_status')->nullable();
            $table->string('to_status')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();

            $table->index(['inquiry_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inquiry_events');
        Schema::dropIfExists('application_events');
        Schema::dropIfExists('applications');
        Schema::dropIfExists('vacancy_translations');
        Schema::dropIfExists('vacancies');
        Schema::dropIfExists('complaint_events');
        Schema::dropIfExists('complaints');
        Schema::dropIfExists('sla_policies');
        Schema::dropIfExists('documents');
        Schema::dropIfExists('service_attachments');
        Schema::dropIfExists('content_revisions');
        Schema::dropIfExists('audit_logs');
    }
};
