<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('movie');
            $table->string('cinema');
            $table->string('time');
            $table->string('seats')->nullable();
            $table->string('combo')->nullable();
            $table->integer('total_price')->default(0);
            $table->string('qr_code');
            $table->string('status')->default('paid');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tickets');
    }
};