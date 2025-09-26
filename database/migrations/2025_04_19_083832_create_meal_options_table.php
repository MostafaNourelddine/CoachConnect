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
        Schema::create('meal_options', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('meal_id')->constrained('meals');
            $table->integer('option_number');
            $table->text('description')->nullable();
            $table->integer('proteins');
            $table->integer('calories');
            $table->integer('gram');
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
        Schema::dropIfExists('meal_options');
    }
};
