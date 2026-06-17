<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up() {
    Schema::create('sets', function (Blueprint $table) {
        $table->id();
        $table->foreignId('workout_id')->constrained()->onDelete('cascade');
        $table->foreignId('exercise_id')->index();
        $table->float('weight');
        $table->integer('reps')->nullable();
        $table->float('one_rm')->nullable();
        $table->timestamps();
        $table->softDeletes();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sets');
    }
};
