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
        Schema::create('record_index_values', function (Blueprint $table) {
            $table->id();
            $table->foreignId('record_id')->constrained('records', 'record_id')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('index_id')->constrained('lib_indeces','index_id')->onUpdate('cascade')->onDelete('cascade');
            $table->string('value');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('record_index_values');
    }
};
