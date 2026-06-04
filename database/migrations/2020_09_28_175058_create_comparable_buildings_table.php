<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateComparableBuildingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('comparable_buildings', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->nullable();
            $table->string('building_name')->nullable();
            $table->double('land_area')->nullable();
            $table->double('floor_area')->nullable();
            $table->double('sale_price')->nullable();
            $table->double('market_rent')->nullable();
            $table->double('yield')->nullable();
            $table->date('date_of_sale')->nullable();
            $table->string('district')->nullable();
            $table->string('parish')->nullable();
            $table->string('remarks')->nullable();
            $table->softDeletes();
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
        Schema::dropIfExists('comparable_buildings');
    }
}
