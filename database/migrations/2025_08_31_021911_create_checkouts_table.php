<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('checkouts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // the logged-in user
            $table->string('address')->nullable(); // delivery address
            $table->unsignedBigInteger('dish_id'); // the dish being ordered
            $table->integer('quantity')->default(1);
            $table->decimal('total_price', 8, 2); // total for this dish * quantity
            $table->string('status')->default('pending'); // pending, paid, delivered
            $table->timestamps();

            // Foreign keys
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('dish_id')->references('id')->on('dishes')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('checkouts');
    }
};
