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
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('name');
            $table->foreignId('restaurantID')->constrained('restaurants')->onDelete('cascade');
            $table->string('description');
            $table->string('cuisine');
            $table->string('category');
            $table->string('price');
            $table->string('diet_restriction');
            $table->string('ingredients');
            $table->float('calories', 8, 2);
            $table->float('protein', 8, 2);
            $table->float('carbs', 8, 2);
            $table->float('fats', 8, 2);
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
        Schema::dropIfExists('menus');
    }
};
