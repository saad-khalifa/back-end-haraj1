<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNotificationsTable extends Migration
{
    public function up()
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary(); // UUID بدل auto-increment id
            $table->string('type'); // نوع الإشعار (مثلاً App\Notifications\NewMessageNotification)
            $table->morphs('notifiable'); // عمودين: notifiable_id (مثلاً user id)، و notifiable_type (مثلاً App\Models\User)
            $table->text('data'); // بيانات الإشعار بصيغة JSON
            $table->timestamp('read_at')->nullable(); // متى قُرئ الإشعار
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('notifications');
    }
}
