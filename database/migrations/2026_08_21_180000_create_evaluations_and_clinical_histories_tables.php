<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->restrictOnDelete();
            $table->date('evaluation_date');
            $table->string('reason');
            $table->text('diagnosis')->nullable();
            $table->text('objective')->nullable();
            $table->text('observations')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['patient_id', 'evaluation_date']);
        });
        Schema::create('evaluation_measurements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evaluation_id')->constrained()->cascadeOnDelete();
            $table->string('type');
            $table->string('name');
            $table->string('side', 20)->nullable();
            $table->string('value', 100)->nullable();
            $table->string('unit', 50)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
        Schema::create('clinical_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->restrictOnDelete();
            $table->date('entry_date');
            $table->string('title');
            $table->text('notes');
            $table->timestamps();
            $table->index(['patient_id', 'entry_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clinical_histories');
        Schema::dropIfExists('evaluation_measurements');
        Schema::dropIfExists('evaluations');
    }
};
