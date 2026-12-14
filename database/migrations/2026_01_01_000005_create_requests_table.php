<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('requests', function (Blueprint $table) {
            $table->id('request_id');
            $table->unsignedBigInteger('recipient_id');
            $table->unsignedBigInteger('donation_id');
            $table->unsignedInteger('quantity_needed');
            $table->enum('urgency_level', ['low','medium','high'])->default('medium');
            $table->enum('status', ['pending','matched','cancelled','completed','rejected'])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->foreign('recipient_id')->references('recipient_id')->on('recipients')->cascadeOnDelete();
            $table->foreign('donation_id')->references('donation_id')->on('donations')->cascadeOnDelete();
            $table->index(['donation_id','status']);
        });
    }
    public function down(): void { Schema::dropIfExists('requests'); }
};
