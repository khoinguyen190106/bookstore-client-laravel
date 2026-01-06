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
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();

        $table->string('full_name');
        $table->string('phone', 20);
        $table->string('address');

        $table->enum('status', ['pending','processing','completed','cancelled'])
              ->default('pending');

        $table->decimal('total', 10, 2);
        $table->enum('payment_method', ['cod','bank','vnpay'])->default('cod');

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
        Schema::dropIfExists('orders');
    }
};
