<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->default("");
            $table->unsignedInteger('parent_id')->default(0);
            $table->string('description')->nullable();
            $table->string('status')->default("published")->nullable();
            $table->integer('author_id')->nullable();
            $table->string('author_type')->default("Botble\ACL\Models\User")->nullable();
            $table->string('icon')->nullable();
            $table->unsignedInteger('order')->default(0);
            $table->unsignedInteger('is_featured')->default(0);
            $table->unsignedInteger('is_default')->default(0);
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
        Schema::dropIfExists('categories');
    }
}
