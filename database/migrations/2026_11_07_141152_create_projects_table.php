<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();

            // Project Owner
            $table->foreignId('client_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Project Information
            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            $table->string('title');
            $table->text('description');

            // Project Attachments
            $table->json('attachments')->nullable();

            // Budget Information
            $table->enum('budget_type', ['fixed', 'hourly']);
            $table->decimal('budget_min', 10, 2);
            $table->decimal('budget_max', 10, 2);

            // Project Requirements
            $table->enum('experience_level', [
                'beginner',
                'intermediate',
                'expert'
            ]);

            $table->date('deadline')->nullable();

            // Project Status
            $table->enum('status', [
                'pending',
                'open',
                'in_progress',
                'completed',
                'rejected',
                'closed'
            ])->default('pending');

            // Active / Inactive
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};