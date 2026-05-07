<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmailsTable extends Migration
{
    public function up()
    {
        Schema::create('emails', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sender_id')->constrained('users')->onDelete('cascade');
            $table->string('recipient_email');
            $table->string('subject');
            $table->text('body')->nullable();
            $table->boolean('is_read')->default(false);
            $table->boolean('is_starred')->default(false);
            $table->boolean('is_deleted')->default(false);
            $table->timestamps();

            // Добавим индексы для ускорения поиска
            $table->index('recipient_email');
            $table->index('sender_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('emails');
    }
}