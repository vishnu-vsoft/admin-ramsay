<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateValuationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('valuations', function (Blueprint $table) {
            $table->id();
            $table->string('date')->default('');
            $table->unsignedInteger("category_id")->default(9)->nullable();
            $table->integer('status_id')->nullable();
            $table->string('status')->default('');
            $table->string('source')->default('');
            $table->integer("client_id")->nullable();
            $table->integer("appraiser_id")->nullable();
            $table->integer("applicant_id")->nullable();
            $table->string("legal_decription")->default("")->nullable();
            $table->string("title_reference")->default("")->nullable();
            $table->string("country")->default("")->nullable();
            $table->string("state")->default("")->nullable();
            $table->string("city_municipality")->default("")->nullable();
            $table->string("district")->default("")->nullable();
            $table->string("region")->default("")->nullable();
            $table->string("latitude")->default("")->nullable();
            $table->string("longitude")->default("")->nullable();

            $table->string("cadastral_no")->default("")->nullable();
            $table->string("house_no")->default("")->nullable();
            $table->string("apartment_no")->default("")->nullable();

            $table->string("property_no")->default("")->nullable();
            $table->string("block_no")->default("")->nullable();
            $table->string("parcel")->default("")->nullable();
            $table->string("volume")->default("")->nullable();
            $table->string("folio")->default("")->nullable();
            $table->string("caveat_property_title")->default("")->nullable();
            $table->string("property_appraised")->default("")->nullable();
            $table->string("market_value")->default("")->nullable();
            $table->string("fractionalInterestRadio")->default("")->nullable();
            $table->string("existing_use")->default("")->nullable();
            $table->string("comment_property_details")->default("")->nullable();
            $table->string("occupied_by")->default("")->nullable();

            $table->timestamps();
        });

        // Schema::create('valuations', function (Blueprint $table) {
        //     $table->id();
        //     $table->string('first_name')->default('No Name');
        //     $table->string("last_name")->default("");
        //     $table->unsignedInteger("category_id")->nullable();
        //     $table->string("phone")->nullable();
        //     $table->string("email")->nullable();
        //     $table->unsignedInteger("address_id")->nullable();
        //     $table->year("year_built")->nullable();
        //     $table->unsignedInteger("number_bedroom")->default(1);
        //     $table->unsignedInteger("number_bathroom")->default(1);
        //     $table->unsignedInteger("square")->default(1);
        //     $table->text("remarks")->nullable();
        //     $table->timestamp("proposed_time");
        //     $table->unsignedInteger("valuation_request_id")->default(1);
        //     $table->integer('status_id')->nullable();
        //     $table->timestamps();
        // });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('valuations');
    }
}
