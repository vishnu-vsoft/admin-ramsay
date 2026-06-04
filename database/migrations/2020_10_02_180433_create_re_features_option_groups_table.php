<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReFeaturesOptionGroupsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('re_features_option_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name')->default('No Name')->unique();
            $table->smallInteger('multiselect_integer')->default(1);
            $table->smallInteger('mandatory')->default(1);
            $table->smallInteger('active')->default(1);
            $table->string('table_name1')->nullable();
            $table->string('table_name2')->nullable();
            $table->string('type')->nullable();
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
        Schema::dropIfExists('re_features_option_groups');
    }
}
