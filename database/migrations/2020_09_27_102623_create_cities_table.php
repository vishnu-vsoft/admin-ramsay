<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cities', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('state_name')->nullable()->comment('parish_name');
            $table->unsignedInteger('state_id')->nullable()->comment('parish');
            $table->unsignedInteger('country_id')->default(52)->nullable();
            $table->string('country_name')->default('Barbados')->nullable();
            $table->integer('is_featured')->default(0);
            $table->integer('id_default')->default(0);
            $table->unsignedInteger('status_id')->nullable()->default(2);
            $table->string('status')->default('published');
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
        Schema::dropIfExists('cities');
    }
}
