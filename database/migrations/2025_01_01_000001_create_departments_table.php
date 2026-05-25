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
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->string('location')->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('email')->nullable();
            $table->integer('total_beds')->default(0);
            $table->integer('available_beds')->default(0);
            $table->boolean('is_active')->default(true);
            $table->json('services')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};
