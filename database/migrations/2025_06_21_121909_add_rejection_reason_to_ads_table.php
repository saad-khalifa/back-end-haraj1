<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('ads', function (Blueprint $table) {
        if (!Schema::hasColumn('ads', 'rejection_reason')) {
        Schema::table('ads', function (Blueprint $table) {
            $table->string('rejection_reason')->nullable()->after('status');
        });
    }
    });
}

public function down()
{
   if (Schema::hasColumn('ads', 'rejection_reason')) {
        Schema::table('ads', function (Blueprint $table) {
            $table->dropColumn('rejection_reason');
        });
    }
}

};
