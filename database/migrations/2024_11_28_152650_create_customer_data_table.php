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
        Schema::create('customer_data', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('customerID')->constrained('customers')->onDelete('cascade');
            $table->float('bmi', 8, 2);
            $table->string('nutritional_suggestions')->nullable();
            $table->float('calories', 8, 2);
            $table->float('protein', 8, 2);
            $table->float('carbs', 8, 2);
            $table->float('fats', 8, 2);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('customer_data');
    }
};
