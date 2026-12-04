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
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('city')->nullable();
            $table->string('sub_region')->nullable();
            $table->string('event_category')->nullable();
            $table->string('area')->nullable();
            $table->date('event_date')->nullable();
            $table->string('date_label')->nullable();
            $table->text('equipment')->nullable();
            $table->text('description')->nullable();
            $table->json('overview_paragraphs')->nullable();
            $table->json('equipment_breakdown')->nullable();
            $table->json('service_area_districts')->nullable();
            $table->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $table->string('image')->nullable();
            $table->boolean('active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
