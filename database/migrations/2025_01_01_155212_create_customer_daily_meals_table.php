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
        Schema::create('customer_daily_meals', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('customerID')->constrained('customers')->onDelete('cascade');
            $table->foreignId('restaurantID')->constrained('restaurants')->onDelete('cascade');
            $table->foreignId('menuID')->constrained('menus')->onDelete('cascade');
            $table->foreignId('recipeID')->constrained('recipes')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('customer_daily_meals');
    }
};
