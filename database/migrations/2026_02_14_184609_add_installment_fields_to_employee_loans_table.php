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
        Schema::table('employee_loans', function (Blueprint $table) {
            $table->decimal('installment_amount', 10, 2)->nullable(); // قيمة القسط
            $table->integer('installment_count')->nullable(); // عدد الأقساط
            $table->string('installment_frequency')->nullable(); // شهريًا أو أسبوعيًا
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employee_loans', function (Blueprint $table) {
            //
        });
    }
};
