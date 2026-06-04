<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAddressesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('addresses', function (Blueprint $table) {
            $table->id();
            $table->string('line1')->nullable();
            $table->string('line2')->nullable();
            $table->string('landmark')->nullable();
            $table->unsignedInteger('city_id')->nullable()->comment('parish');
            $table->string('city_name')->nullable()->comment('parish_name');
            $table->string('state_name')->nullable()->comment('parish_name');
            $table->unsignedInteger('state_id')->nullable()->comment('parish');
            $table->unsignedInteger('zip_code')->nullable();
            $table->decimal("latitude")->default(0);
            $table->decimal("longitude")->default(0);
            $table->unsignedInteger('country_id')->default(52)->nullable();
            $table->string('country_name')->default('Barbados')->nullable();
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
        Schema::dropIfExists('addresses');
    }
}
