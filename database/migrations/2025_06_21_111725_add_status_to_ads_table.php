<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatusToAdsTable extends Migration
{
    public function up()
    {
        Schema::table('ads', function (Blueprint $table) {
if (!Schema::hasColumn('ads', 'status')) {
        Schema::table('ads', function (Blueprint $table) {
            $table->string('status')->default('pending')->after('price');
        });
    }        });
    }

    public function down()
    {
        Schema::table('ads', function (Blueprint $table) {
            $table->dropColumn('status');  // حذف العمود عند التراجع
        });
    }
}
