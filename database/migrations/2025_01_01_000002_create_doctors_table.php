<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('specialization');
            $table->string('license_number')->unique();
            $table->json('qualifications')->nullable();
            $table->integer('experience')->default(0);
            $table->foreignId('department_id')->nullable()->constrained()->onDelete('set null');
            $table->decimal('consultation_fee', 10, 2)->default(0);
            $table->json('available_days')->nullable();
            $table->json('available_time_slots')->nullable();
            $table->integer('max_patients_per_day')->default(20);
            $table->decimal('rating', 3, 2)->default(0);
            $table->integer('total_reviews')->default(0);
            $table->boolean('is_available')->default(true);
            $table->text('bio')->nullable();
            $table->json('languages')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};
