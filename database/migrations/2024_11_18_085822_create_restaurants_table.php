<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('restaurants', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('name');
            $table->foreignId('ownerID')->constrained('restaurant_owners')->onDelete('cascade');
            $table->string('description');
            $table->string('phone');
            $table->string('address');
            $table->string('offday');
            $table->string('opening_hour_start')->default('08:00 AM');
            $table->string('opening_hour_end')->default('22:00 PM');
            $table->string('cuisine');
            $table->string('ambiance');
            $table->string('occasion');
            $table->string('requirement');
            $table->string('website_link');
            $table->string('image');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('restaurants');
    }
};
