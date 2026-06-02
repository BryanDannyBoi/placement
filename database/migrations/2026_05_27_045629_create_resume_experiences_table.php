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
    Schema::create('resume_experiences', function (Blueprint $table) {

        $table->id();

        $table->unsignedBigInteger('resume_id');

        $table->string('company');

        $table->string('role');

        $table->date('start_date')->nullable();

        $table->date('end_date')->nullable();

        $table->text('description')->nullable();

        $table->timestamps();

        $table->foreign('resume_id')
              ->references('id')
              ->on('resumes')
              ->onDelete('cascade');

    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resume_experiences');
    }
};
