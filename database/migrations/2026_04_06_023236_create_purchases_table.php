<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique();
            $table->unsignedBigInteger('member_id')->nullable();
            $table->boolean('is_member')->default(false);
            $table->decimal('total_price', 15, 2);
            $table->decimal('points_used', 15, 2)->default(0);
            $table->decimal('final_price', 15, 2);
            $table->decimal('payment', 15, 2);
            $table->decimal('change', 15, 2)->default(0);
            $table->unsignedBigInteger('user_id');
            $table->dateTime('purchase_date');
            $table->foreign('member_id')->references('id')->on('members')->onDelete('set null');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('purchases');
    }
};