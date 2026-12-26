<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('test_services', function (Blueprint $table) {
            $table->decimal('price', 12, 2)->nullable()->after('description');
            $table->string('duration')->nullable()->after('price');
            $table->string('requirements')->nullable()->after('duration');
        });
    }

    public function down(): void
    {
        Schema::table('test_services', function (Blueprint $table) {
            $table->dropColumn(['price', 'duration', 'requirements']);
        });
    }
};
