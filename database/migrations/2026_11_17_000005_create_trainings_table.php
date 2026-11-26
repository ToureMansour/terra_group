<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trainings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title_fr');
            $table->string('title_en');
            $table->text('description_fr')->nullable();
            $table->text('description_en')->nullable();
            $table->text('objectives_fr')->nullable();
            $table->text('objectives_en')->nullable();
            $table->text('skills_fr')->nullable();
            $table->text('skills_en')->nullable();
            $table->text('modalities_fr')->nullable();
            $table->text('modalities_en')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_published')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index(['department_id', 'is_published']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trainings');
    }
};
