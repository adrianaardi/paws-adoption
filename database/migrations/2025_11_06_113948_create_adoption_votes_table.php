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
        Schema::create('adoption_votes', function (Blueprint $table) {
            $table->id();

            // Link this vote to the adoption request and the user who voted
            $table->unsignedBigInteger('adoption_request_id');
            $table->unsignedBigInteger('user_id');

            // Store the vote decision (approve / deny)
            $table->string('decision');

            // Each user can only vote once per adoption request
            $table->unique(['adoption_request_id', 'user_id']);

            // Foreign key constraints
            $table->foreign('adoption_request_id')
                  ->references('id')->on('adoption_requests')
                  ->onDelete('cascade');

            $table->foreign('user_id')
                  ->references('id')->on('users')
                  ->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('adoption_votes');
    }
};
