<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id('message_id');

            $table->unsignedBigInteger('match_id');
            $table->unsignedBigInteger('sender_user_id');

            $table->text('message');
            $table->timestamp('read_at')->nullable();

            $table->timestamps();

            $table->foreign('match_id')
                ->references('match_id')
                ->on('matches')
                ->cascadeOnDelete();

            $table->foreign('sender_user_id')
                ->references('user_id')
                ->on('users')
                ->cascadeOnDelete();

            $table->index(['match_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
