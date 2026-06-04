<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddValuationOptionMapingTable extends Migration
{
    public function up()
    {
        Schema::create('valuation_option_mapings', function (Blueprint $table) {
            $table->id();
            $table->string('option')->default('');
            $table->integer("valuation_id")->default(0);
            $table->string('value')->default('');
            $table->string('explanation')->nullable()->default('');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('valuation_option_mapings');
    }

}
