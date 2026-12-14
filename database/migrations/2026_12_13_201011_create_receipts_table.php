<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('receipts', function (Blueprint $table) {
            $table->id('receipt_id');

            $table->unsignedBigInteger('match_id')->unique();

            $table->string('receipt_number')->unique();
            $table->timestamp('issued_at');

            $table->timestamps();

            $table->foreign('match_id')
                ->references('match_id')
                ->on('matches')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('receipts');
    }
};
