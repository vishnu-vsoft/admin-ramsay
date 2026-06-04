<?php
/**
 * Author:              Soumya
 * Created at:          8/25/2020 12:33 AM
 * Purpose:             To make settings table
 */
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->increments('id');
            $table->string('key',250)->nullable();
            $table->text('value')->nullable();
            $table->enum('type', ['GENERAL', 'WEBSITE','MISC'])->default('MISC');
            $table->tinyInteger('required')->default(1);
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
        Schema::dropIfExists('settings');
    }
}
