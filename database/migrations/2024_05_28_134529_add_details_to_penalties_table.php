<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDetailsToPenaltiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('penalties', function (Blueprint $table) {
            $table->string('client_name')->nullable();
            $table->string('client_cne')->nullable();
            $table->string('car_marque')->nullable();
            $table->string('car_immatriculation')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('penalties', function (Blueprint $table) {
            $table->dropColumn('client_name');
            $table->dropColumn('client_cne');
            $table->dropColumn('car_marque');
            $table->dropColumn('car_immatriculation');
        });
    }
}
