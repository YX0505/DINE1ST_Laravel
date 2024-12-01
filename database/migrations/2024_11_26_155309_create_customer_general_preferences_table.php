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
        Schema::create('customer_general_preferences', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('customerID')->constrained('customers')->onDelete('cascade');
            $table->string('gender')->nullable();
            $table->integer('age')->nullable();
            $table->double('weight_(kg)')->nullable();
            $table->double('height_(m)')->nullable();
            $table->string('occupation')->nullable();
            $table->string('goal')->nullable();
            $table->string('activity_levels')->nullable();
            $table->string('meal_times_in_a_day')->nullable();
            $table->string('social_dining_preference')->nullable();
            $table->string('preferred_flavour')->nullable();
            $table->integer('preferred_flavour_level')->nullable();
            $table->string('favourite_cuisine1')->nullable();
            $table->string('favourite_cuisine2')->nullable();
            $table->string('favourite_cuisine3')->nullable();
            $table->string('favourite_food')->nullable();
            $table->string('diet_restrictions')->nullable();
            $table->string('allergies')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('customer_general_preferences');
    }
};
