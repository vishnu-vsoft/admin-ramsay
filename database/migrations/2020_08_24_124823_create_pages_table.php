<?php
/**
 * Author:              Soumya
 * Created at:          8/24/2020 06:56 PM
 * Purpose:             To make pages table
 */
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pages', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name',250)->nullable();
            $table->text('content')->nullable();
            $table->string('image',250)->nullable();
            $table->string('status',250)->default('published');
            $table->text('decription')->nullable();
            $table->string('seo_title',250)->nullable();
            $table->text('seo_description')->nullable();
            $table->string('slug',250)->nullable();
            $table->tinyInteger('is_featured')->default(0);
            $table->integer('insert_transaction_id')->nullable();
            $table->integer('update_transaction_id')->nullable();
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
        Schema::dropIfExists('pages');
    }
}
