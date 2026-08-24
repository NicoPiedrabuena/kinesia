<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->unique()->after('professional_id')->constrained()->nullOnDelete();
        });
        Schema::create('patient_exercise_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('routine_assignment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('routine_exercise_id')->constrained()->restrictOnDelete();
            $table->date('scheduled_date');
            $table->string('status', 20)->default('scheduled');
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->unique(['routine_assignment_id', 'routine_exercise_id', 'scheduled_date'], 'patient_log_unique');
        });
        Schema::create('patient_feedback', function (Blueprint $table) {
            $table->id();
            $table->foreignId('routine_assignment_id')->constrained()->cascadeOnDelete();
            $table->timestamp('performed_at');
            $table->unsignedTinyInteger('pain_before')->nullable();
            $table->unsignedTinyInteger('pain_after')->nullable();
            $table->string('difficulty', 20)->nullable();
            $table->text('comment')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_feedback');
        Schema::dropIfExists('patient_exercise_logs');
        Schema::table('patients', fn (Blueprint $table) => $table->dropConstrainedForeignId('user_id'));
    }
};
