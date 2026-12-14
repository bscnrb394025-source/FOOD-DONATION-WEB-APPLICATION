<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('donations', function (Blueprint $table) {
            $table->id('donation_id');
            $table->unsignedBigInteger('donor_id');
            $table->string('food_type', 120);
            $table->unsignedInteger('quantity');
            $table->string('unit', 30)->default('items');
            $table->text('description')->nullable();
            $table->date('expiry_date');
            $table->string('location', 150);
            $table->enum('status', ['pledged','matched','in_transit','delivered','completed','withdrawn','expired'])
                ->default('pledged');
            $table->timestamp('date_posted')->useCurrent();
            $table->timestamps();
            $table->foreign('donor_id')->references('donor_id')->on('donors')->cascadeOnDelete();
            $table->index(['status','expiry_date']);
            $table->index(['food_type','location']);
        });
    }
    public function down(): void { Schema::dropIfExists('donations'); }
};
