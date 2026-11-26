<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name_fr');
            $table->string('name_en');
            $table->string('manager_name')->nullable();
            $table->string('manager_title_fr')->nullable();
            $table->string('manager_title_en')->nullable();
            $table->string('assistant_name')->nullable();
            $table->text('support_team_fr')->nullable();
            $table->text('support_team_en')->nullable();
            $table->text('description_fr');
            $table->text('description_en');
            $table->text('mission_fr');
            $table->text('mission_en');
            $table->string('image')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};
