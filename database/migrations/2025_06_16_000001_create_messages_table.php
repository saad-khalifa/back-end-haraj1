<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMessagesTable extends Migration
{
    public function up()
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();

            // المرسل
            $table->foreignId('sender_id')
                ->constrained('users')
                ->onDelete('cascade');

            // المستقبل
            $table->foreignId('receiver_id')
                ->constrained('users')
                ->onDelete('cascade');

            // رسالة أصلية (رد على رسالة)
            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('messages')
                ->onDelete('cascade');

            // الإعلان المرتبط (اختياري)
            $table->foreignId('ad_id')
                ->nullable()
                ->constrained('ads')
                ->onDelete('cascade');

            // نص الرسالة
            $table->text('message');

            // حالة القراءة
            $table->boolean('is_read')->default(false);

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('messages');
    }
}
