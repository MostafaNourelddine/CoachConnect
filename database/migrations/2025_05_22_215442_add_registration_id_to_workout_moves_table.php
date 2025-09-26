<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRegistrationIdToWorkoutMovesTable extends Migration
{
    public function up()
    {
        Schema::table('workout_moves', function (Blueprint $table) {
            // Add registration_id as unsignedBigInteger and nullable first (to avoid issues)
            $table->unsignedBigInteger('registration_id')->nullable()->after('day_id');

            // Optionally, add foreign key constraint if you want
            $table->foreign('registration_id')->references('id')->on('client_registrations')->onDelete('cascade');
        });

        // Optional: Backfill existing rows with registration_id by joining day -> registration
        // You can run raw SQL here or do it manually in tinker or seeders
    }

    public function down()
    {
        Schema::table('workout_moves', function (Blueprint $table) {
            $table->dropForeign(['registration_id']);
            $table->dropColumn('registration_id');
        });
    }
}
