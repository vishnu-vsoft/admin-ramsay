<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReFeaturesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('re_features', function (Blueprint $table) {
            $table->id();
            $table->string('value')->nullable();
            $table->string('name');
            $table->integer('parent_id')->nullable();
            $table->integer('re_feature_option_group_id');
            $table->integer('order')->default(1);
            $table->integer('is_text')->default(0);
            $table->string('icon')->nullable();
            $table->smallInteger('active')->default(1);
            $table->string('status')->default('published');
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
        Schema::dropIfExists('re_features');
    }
}
