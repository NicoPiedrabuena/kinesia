<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exercises', function (Blueprint $table) {
            $table->id();
            $table->foreignId('professional_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('category')->index();
            $table->string('body_area')->index();
            $table->text('description')->nullable();
            $table->text('instructions')->nullable();
            $table->boolean('active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('exercise_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exercise_id')->constrained()->cascadeOnDelete();
            $table->string('type', 20);
            $table->string('disk');
            $table->string('path');
            $table->string('original_name');
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('size')->nullable();
            $table->timestamps();
            $table->unique(['exercise_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exercise_media');
        Schema::dropIfExists('exercises');
    }
};
