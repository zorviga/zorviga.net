<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('inspector')->after('email');
            $table->string('facility_name')->nullable()->after('role');
        });

        Schema::create('facilities', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('location');
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('sku')->unique();
            $table->string('name');
            $table->string('category');
            $table->timestamps();
        });

        Schema::create('inspection_projects', function (Blueprint $table) {
            $table->id();
            $table->string('project_code')->unique();
            $table->string('name');
            $table->foreignId('facility_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('production_line');
            $table->string('batch_number');
            $table->text('criteria');
            $table->string('status')->default('active'); // active, completed, on_hold
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('inspection_records', function (Blueprint $table) {
            $table->id();
            $table->string('record_code')->unique();
            $table->foreignId('project_id')->constrained('inspection_projects')->cascadeOnDelete();
            $table->foreignId('inspector_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('reviewer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('inspected_at');
            $table->string('outcome')->default('pending_review'); // passed, rejected, pending_review
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('image_evidences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inspection_record_id')->constrained('inspection_records')->cascadeOnDelete();
            $table->string('title');
            $table->string('file_path');
            $table->string('category')->default('surface');
            $table->timestamp('captured_at');
            $table->foreignId('uploaded_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('defect_findings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inspection_record_id')->constrained('inspection_records')->cascadeOnDelete();
            $table->string('category');
            $table->string('severity')->default('minor'); // critical, major, minor
            $table->text('description');
            $table->string('review_decision')->default('open'); // open, accepted, rejected
            $table->text('reviewer_comment')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('corrective_actions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('defect_finding_id')->constrained('defect_findings')->cascadeOnDelete();
            $table->string('title');
            $table->string('responsible_team');
            $table->date('due_date');
            $table->string('status')->default('open'); // open, in_progress, resolved
            $table->text('resolution_notes')->nullable();
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action');
            $table->string('entity_type');
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->text('details');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('corrective_actions');
        Schema::dropIfExists('defect_findings');
        Schema::dropIfExists('image_evidences');
        Schema::dropIfExists('inspection_records');
        Schema::dropIfExists('inspection_projects');
        Schema::dropIfExists('products');
        Schema::dropIfExists('facilities');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'facility_name']);
        });
    }
};
