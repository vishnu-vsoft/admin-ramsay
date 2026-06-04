<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateValuationRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('valuation_requests', function (Blueprint $table) {
            $table->id();
            $table->string('first_name')->default('No Name');
            $table->string("last_name")->default("");
            $table->unsignedInteger("category_id")->nullable();
            $table->string("phone")->nullable();
            $table->string("email")->nullable();
            $table->unsignedInteger("address_id")->nullable();
            $table->year("year_built")->nullable();
            $table->unsignedInteger("number_bedroom")->default(1);
            $table->unsignedInteger("number_bathroom")->default(1);
            $table->unsignedInteger("square")->default(1);
            $table->text("remarks")->nullable();
            $table->timestamp("proposed_time");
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
        Schema::dropIfExists('valuation_requests');
    }
}
