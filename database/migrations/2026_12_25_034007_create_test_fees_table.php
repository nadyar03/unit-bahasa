<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('test_fees', function (Blueprint $table) {
            $table->id();
            $table->string('test_name');
            $table->string('description')->nullable();
            $table->decimal('fee', 12, 2);
            $table->string('status')->default('aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('test_fees');
    }
};