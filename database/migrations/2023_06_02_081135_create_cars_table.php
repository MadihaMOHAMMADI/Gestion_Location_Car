<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCarsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
           
            $table->string('marque');
            $table->string('model');
            $table->string('year');
            $table->string('color');
            $table->mediumText('image')->nullable();
            $table->string('immatriculation');
            $table->integer('kilometrage'); // Corrected column name from 'kilomerage' to 'kilometrage'
            $table->date('date_assurance');
            $table->string('etat');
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
        Schema::dropIfExists('cars');
    }
}
