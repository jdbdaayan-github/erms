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
        Schema::create('lib_classifications', function (Blueprint $table) {
            $table->id('class_id');
            $table->string('class_code');
            $table->string('class_name');
            $table->string('class_desc');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('modified_by')->nullable();
            $table->foreign('created_by')
                  ->references('user_id') 
                  ->on('users') 
                  ->onDelete('cascade')
                  ->onUpdate('cascade');

            $table->foreign('modified_by')
                  ->references('user_id')
                  ->on('users')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
            $table->string('deleted');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lib_classifications');
    }
};
