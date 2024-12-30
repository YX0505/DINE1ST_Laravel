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
        Schema::create('recipes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customerID')->constrained('customers')->onDelete('cascade');
            $table->string('name');
            $table->string('description');
            $table->string('category');
            $table->string('cuisine');
            $table->string('servings');
            $table->string('ingredients');
            $table->string('directions');
            $table->string('prepTime');
            $table->string('cookTime');
            $table->float('calories', 8, 2);
            $table->float('protein', 8, 2);
            $table->float('carbs', 8, 2);
            $table->float('fats', 8, 2);
            $table->string('image')->nullable();
            $table->string('video')->nullable();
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
        Schema::dropIfExists('recipes');
    }
};
