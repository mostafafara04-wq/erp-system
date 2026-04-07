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
        Schema::create('treasury_transactions', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->enum('type', ['deposit', 'withdraw']);
            $table->decimal('amount', 12, 2);
            $table->foreignId('related_id')->nullable();
            $table->string('related_type')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete(); 
            $table->timestamps();
        });
    }



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('treasury_transactions');
    }
};
