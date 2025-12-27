<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bkashes', function (Blueprint $table) {
            $table->id();
            $table->string('live_link')->nullable();
            $table->string('sandbox_link')->nullable();
            $table->string('username')->nullable();
            $table->string('password')->nullable();
            $table->string('app_key')->nullable();
            $table->string('app_secret')->nullable();
            $table->text('token')->nullable();
            $table->integer('token_expired')->nullable();
            $table->text('refresh_token')->nullable();
            $table->longText('token_response')->nullable();
            $table->bigInteger('last_fetch')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bkashes');
    }
};
