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
        Schema::table('student_profiles', function (Blueprint $table) {

            $table->json('certificate_status')->nullable();

            $table->text('verification_remark')->nullable();

            $table->timestamp('verified_at')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('student_profiles', function (Blueprint $table) {

            $table->dropColumn([
                'certificate_status',
                'verification_remark',
                'verified_at'
            ]);

        });
    }
};