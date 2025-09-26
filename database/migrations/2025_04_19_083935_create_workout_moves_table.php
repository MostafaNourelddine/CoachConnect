<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('workout_moves', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('day_id')->constrained('workout_days');
            $table->string('name');
            $table->integer('sets');
            $table->integer('reps');
            $table->string('video_url')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('workout_moves');
    }
};
