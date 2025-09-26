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
        Schema::table('workout_moves', function (Blueprint $table) {
            $table->integer('move_order')->default(0)->after('day_id');
        });
    }

    public function down()
    {
        Schema::table('workout_moves', function (Blueprint $table) {
            $table->dropColumn('move_order');
        });
    }

};
