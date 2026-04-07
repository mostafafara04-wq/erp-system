<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('stock_transfers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('from_warehouse_id');
            $table->unsignedBigInteger('to_branch_id');
            $table->unsignedBigInteger('product_id');
            $table->integer('quantity');
            $table->unsignedBigInteger('user_id');
            $table->timestamps();

            $table->foreign('from_warehouse_id')->references('id')->on('warehouses')->cascadeonDelete();
            $table->foreign('to_branch_id')->references('id')->on('branches')->cascadeonDelete();
            $table->foreign('product_id')->references('id')->on('products')->cascadeonDelete();
            $table->foreign('user_id')->references('id')->on('users')->cascadeonDelete();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_transfers');
    }
};
