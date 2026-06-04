<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CrmContactTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('crm_contacts', function (Blueprint $table) {
            $table->increments('id');
            $table->string('type')->default('person')->nullable();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('company_id')->nullable();
            $table->string('job_title')->nullable()->index();
            $table->string('category')->nullable();
            $table->string('description')->nullable();
            $table->unsignedInteger("address_id")->nullable();
            $table->string('skype')->nullable();
            $table->unsignedInteger("category_id")->default(1)->nullable();
            $table->integer('refered_by')->nullable();
            $table->string('status', 20)->index();
            $table->timestamps();
            $table->index('created_at');


        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('contacts');
    }
}
