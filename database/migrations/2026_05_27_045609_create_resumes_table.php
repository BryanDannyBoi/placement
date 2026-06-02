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
    Schema::create('resumes', function (Blueprint $table) {

        $table->id();

        $table->unsignedBigInteger('user_id');

        $table->string('title')->nullable();

        $table->string('template')->default('modern');

        $table->string('full_name')->nullable();

        $table->string('email')->nullable();

        $table->string('phone')->nullable();

        $table->string('address')->nullable();

        $table->string('linkedin')->nullable();

        $table->string('github')->nullable();

        $table->string('portfolio')->nullable();

        $table->text('objective')->nullable();

        $table->timestamps();

        $table->foreign('user_id')
              ->references('id')
              ->on('users')
              ->onDelete('cascade');

    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resumes');
    }
};
