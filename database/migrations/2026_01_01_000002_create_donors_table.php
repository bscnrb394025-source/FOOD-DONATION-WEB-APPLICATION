<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('donors', function (Blueprint $table) {
            $table->id('donor_id');
            $table->unsignedBigInteger('user_id')->unique();
            $table->enum('donor_type', ['individual','business','organisation'])->default('individual');
            $table->timestamps();
            $table->foreign('user_id')->references('user_id')->on('users')->cascadeOnDelete();
        });
    }
    public function down(): void { Schema::dropIfExists('donors'); }
};
