<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStatusesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('statuses', function (Blueprint $table) {
            $table->id();
            $table->string('name')->default("");
            $table->string('description')->nullable();
            $table->string('table_name');
            $table->string('class_name')->nullable("badge-primary");
            $table->unsignedInteger('order')->default(0);
            $table->unsignedInteger('is_default')->default(0);
            $table->enum('status_type', ['pending', 'in-progress','closed','deleted'])->default("pending");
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
        Schema::dropIfExists('statuses');
    }
}
