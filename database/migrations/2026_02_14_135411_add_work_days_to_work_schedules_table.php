<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('work_schedules', function (Blueprint $table) {
            $table->integer('work_days_per_month')->default(22)->after('work_hours');
        });
    }

    public function down()
    {
        Schema::table('work_schedules', function (Blueprint $table) {
            $table->dropColumn('work_days_per_month');
        });
    }
};
