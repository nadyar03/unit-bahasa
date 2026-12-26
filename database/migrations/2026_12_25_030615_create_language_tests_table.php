<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('language_tests', function (Blueprint $table) {
            $table->id();
            $table->string('test_name');
            $table->string('slug')->unique();
            $table->date('test_date');
            $table->time('start_time');
            $table->time('end_time')->nullable();
            $table->string('location');
            $table->integer('quota')->default(0);
            $table->decimal('fee', 12, 2)->default(0);
            $table->text('description')->nullable();
            $table->enum('status', ['tersedia', 'penuh', 'ditutup'])->default('tersedia');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('language_tests');
    }
};