<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('supervisor_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->text('expertise_areas');        // comma-separated keywords
            $table->text('research_interests')->nullable();
            $table->text('bio')->nullable();
            $table->unsignedTinyInteger('max_capacity')->default(5);
            $table->unsignedTinyInteger('current_load')->default(0);
            $table->jsonb('embedding_vector')->nullable();
            $table->timestamp('embedding_generated_at')->nullable();
            $table->timestamps();
        });

        Schema::create('past_fyp_projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('abstract')->nullable();
            $table->text('keywords')->nullable();
            $table->unsignedSmallInteger('year');
            $table->string('supervisor_name', 120)->nullable();
            $table->jsonb('embedding_vector')->nullable();
            $table->timestamps();
            $table->index('year');
        });

        Schema::create('supervisor_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('supervisor_id')->constrained('users')->cascadeOnDelete();
            $table->string('proposed_title');
            $table->text('proposed_abstract')->nullable();
            $table->text('keywords')->nullable();
            $table->decimal('similarity_score', 5, 2)->nullable(); // match % at submission time
            $table->string('status', 20)->default('pending');
            $table->text('remarks')->nullable();
            $table->timestamp('responded_at')->nullable();
            $table->timestamps();
            $table->index(['student_id', 'status']);
            $table->index(['supervisor_id', 'status']);
        });

        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->foreignId('supervisor_id')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->text('abstract')->nullable();
            $table->text('keywords')->nullable();
            $table->string('course_code', 10);
            $table->unsignedTinyInteger('overall_progress')->default(0);
            $table->string('status', 20)->default('active');
            $table->timestamps();
            $table->index('supervisor_id');
        });

        Schema::create('milestones', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('course_code', 10);
            $table->date('due_date');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['course_code', 'due_date']);
        });

        Schema::create('progress_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('milestone_id')->constrained('milestones')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->text('notes')->nullable();
            $table->string('file_path')->nullable();
            $table->string('status', 20)->default('pending');
            $table->text('supervisor_feedback')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
            $table->unique(['project_id', 'milestone_id']);
        });

        Schema::create('consultation_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supervisor_id')->constrained('users')->cascadeOnDelete();
            $table->date('slot_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('mode', 10)->default('f2f');
            $table->boolean('is_booked')->default(false);
            $table->timestamps();
            $table->index(['supervisor_id', 'slot_date']);
        });

        Schema::create('consultations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('slot_id')->unique()->constrained('consultation_slots')->cascadeOnDelete();
            $table->foreignId('project_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('supervisor_id')->constrained('users')->cascadeOnDelete();
            $table->string('agenda')->nullable();
            $table->text('meeting_notes')->nullable();
            $table->text('action_items')->nullable();
            $table->string('status', 20)->default('scheduled');
            $table->timestamps();
        });

        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('receiver_id')->constrained('users')->cascadeOnDelete();
            $table->text('body');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
            $table->index(['receiver_id', 'is_read']);
            $table->index(['sender_id', 'receiver_id']);
        });

        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('coordinator_id')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->text('content');
            $table->string('target_role', 20)->default('all');
            $table->timestamps();
        });

        Schema::create('app_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('type', 60);
            $table->string('title');
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->boolean('sent_via_email')->default(false);
            $table->timestamps();
            $table->index(['user_id', 'is_read']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('app_notifications');
        Schema::dropIfExists('announcements');
        Schema::dropIfExists('messages');
        Schema::dropIfExists('consultations');
        Schema::dropIfExists('consultation_slots');
        Schema::dropIfExists('progress_submissions');
        Schema::dropIfExists('milestones');
        Schema::dropIfExists('projects');
        Schema::dropIfExists('supervisor_requests');
        Schema::dropIfExists('past_fyp_projects');
        Schema::dropIfExists('supervisor_profiles');
    }
};
