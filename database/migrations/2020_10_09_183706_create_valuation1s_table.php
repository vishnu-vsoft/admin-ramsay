<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateValuation1sTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */

 public function up()
    {
        Schema::create('valuation1s', function (Blueprint $table) {
            $table->id();
            $table->integer("valuation_id")->default(0);
            $table->string('market_overview_select')->nullable()->default('');
            $table->string('market_demand_select')->nullable()->default('');
            $table->string('price_trend')->nullable()->default('');
            $table->string('preominant')->nullable()->default('');
            $table->string('family_1')->nullable()->default('');
            $table->string('family_2_4')->nullable()->default('');
            $table->string('family_multi')->nullable()->default('');
            $table->string('na_select')->nullable()->default('');
            $table->string('to_years')->nullable()->default('');
            $table->string('price_from')->nullable()->default('');
            $table->string('price_to')->nullable()->default('');
            $table->string('adverserRadio')->nullable()->default('');
            $table->string('primary_school')->nullable()->default('');
            $table->string('secondary_school')->nullable()->default('');
            $table->string('public_transporation')->nullable()->default('');
            $table->string('shopping_facilities')->nullable()->default('');
            $table->string('comment_on_neighbourhood')->nullable()->default('');
            $table->string('primary_school_unit')->nullable()->default('');
            $table->string('secondary_school_unit')->nullable()->default('');
            $table->string('public_transporation_unit')->nullable()->default('');
            $table->string('shopping_facilities_unit')->nullable()->default('');
            $table->string('land_area_grose')->nullable()->default('');
            $table->string('land_area_unit')->nullable()->default('');
            $table->string('road_reserve')->nullable()->default('');
            $table->string('land_area_net')->nullable()->default('');
            $table->string('land_data_source_select')->nullable()->default('');
            $table->string('topography_select')->nullable()->default('');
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
        Schema::dropIfExists('valuation1s');
    }
}
