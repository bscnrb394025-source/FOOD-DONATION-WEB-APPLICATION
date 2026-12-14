<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('recipients', function (Blueprint $table) {
            $table->id('recipient_id');
            $table->unsignedBigInteger('user_id')->unique();
            $table->string('organisation_name', 150)->nullable();
            $table->string('need_category', 100)->nullable();
            $table->timestamps();
            $table->foreign('user_id')->references('user_id')->on('users')->cascadeOnDelete();
        });
    }
    public function down(): void { Schema::dropIfExists('recipients'); }
};
