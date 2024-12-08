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
        Schema::create('feedback', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('customerID')->constrained('customers')->onDelete('cascade');
            $table->string('improvement')->nullable();
            $table->string('bugs')->nullable();
            $table->string('rating')->nullable();
            $table->enum('status', ['Pending Review', 'In Progress', 'Resolved'])->default('Pending Review');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('feedback');
    }
};
