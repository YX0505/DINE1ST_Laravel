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
        Schema::create('customer_preferences', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('customerID');
            $table->string('gender')->nullable();
            $table->integer('age')->nullable();
            $table->double('weight_(kg)')->nullable();
            $table->double('height_(m)')->nullable();
            $table->string('occupation')->nullable();
            $table->integer('meal_times_in_a_day')->nullable();
            $table->string('activity_levels')->nullable();
            $table->string('goal')->nullable();
            $table->string('preferred_flavour')->nullable();
            $table->integer('preferred_flavour_level')->nullable();
            $table->string('favourite_cuisine1')->nullable();
            $table->string('favourite_cuisine2')->nullable();
            $table->string('favourite_cuisine3')->nullable();
            $table->string('favourite_food')->nullable();
            $table->string('diet_restrictions')->nullable();
            $table->string('allergies')->nullable();
            $table->string('social_dining_preference')->nullable();
            $table->string('dining_option1')->nullable();
            $table->string('dining_option2')->nullable();
            $table->string('dining_option3')->nullable();
            $table->string('preferred_dining_location')->nullable();
            $table->string('occasion')->nullable();
            $table->string('ambiance')->nullable();
            $table->string('specific_requirements')->nullable();
            $table->string('acceptable_price_range')->nullable();
            $table->string('interested_recipe')->nullable();
            $table->string('cooking_skills')->nullable();
            $table->string('cooking_goals')->nullable();
            $table->string('unwanted_ingredients')->nullable();
            $table->string('kitchen_tools')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('customer_preferences');
    }
};
