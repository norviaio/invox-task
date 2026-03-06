<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ai_analysis_log', function (Blueprint $table) {
            $table->id();
            $table->string('image_path')->nullable();
            $table->boolean('success');
            $table->string('message')->nullable();
            $table->integer('class')->nullable();
            $table->decimal('confidence', 5, 4)->nullable();
            $table->dateTime('request_timestamp')->nullable();
            $table->dateTime('response_timestamp')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_analysis_log');
    }
};
