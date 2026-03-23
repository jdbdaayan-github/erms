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
        Schema::create('series_index_mapping', function (Blueprint $table) {
            $table->id();
            $table->foreignId('series_id')->constrained('lib_record_series', 'series_id')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('index_id')->constrained('lib_indeces','index_id')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('series_index_mapping');
    }
};
