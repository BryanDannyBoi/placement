<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('interviews', function (Blueprint $table) {
        $table->id();
        $table->string('company_name');
        $table->string('job_title');
        $table->date('interview_date');
        $table->time('interview_time');
        $table->string('mode'); // Online / Offline
        $table->string('location')->nullable(); // Google Meet link or venue
        $table->text('notes')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interviews');
    }
};
