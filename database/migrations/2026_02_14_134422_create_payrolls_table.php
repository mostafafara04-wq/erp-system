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
        Schema::create('payrolls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeonDelete();
            $table->date('start_date');
            $table->date('end_date');   
            // بيانات الحضور والانصراف المجمعة
            $table->integer('work_days')->default(0);       // عدد أيام العمل
            $table->integer('absent_days')->default(0);     // عدد أيام الغياب
            $table->decimal('worked_hours', 8, 2)->default(0);   // ساعات العمل الفعلية
            $table->decimal('overtime_hours', 8, 2)->default(0); // الساعات الإضافية
            $table->integer('late_minutes')->default(0);    // دقائق التأخير

            // الحسابات المالية
            $table->decimal('basic_salary', 10, 2)->default(0);   // المرتب الأساسي
            $table->decimal('overtime_amount', 10, 2)->default(0); // قيمة الأوفر تايم
            $table->decimal('late_deduction', 10, 2)->default(0);  // خصم التأخير
            $table->decimal('absence_deduction', 10, 2)->default(0); // خصم الغياب
            $table->decimal('net_salary', 10, 2)->default(0);       // المرتب النهائي

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payrolls');
    }
};
