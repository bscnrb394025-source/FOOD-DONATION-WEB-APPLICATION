<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('matches', function (Blueprint $table) {
            $table->id('match_id');
            $table->unsignedBigInteger('donation_id')->unique();
            $table->unsignedBigInteger('request_id')->unique();
            $table->timestamp('match_date')->useCurrent();
            $table->enum('delivery_status', ['matched','in_transit','delivered','confirmed'])->default('matched');
            $table->timestamp('confirmation_date')->nullable();
            $table->timestamps();
            $table->foreign('donation_id')->references('donation_id')->on('donations')->cascadeOnDelete();
            $table->foreign('request_id')->references('request_id')->on('requests')->cascadeOnDelete();
        });
    }
    public function down(): void { Schema::dropIfExists('matches'); }
};
