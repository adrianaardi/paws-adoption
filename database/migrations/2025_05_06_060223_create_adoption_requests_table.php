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
    Schema::create('adoption_requests', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('animal_id');
        $table->string('applicant_name');
        $table->string('email');
        $table->string('phone');
        $table->text('reason');
        $table->timestamps();

        // Foreign key (optional for now)
        // $table->foreign('animal_id')->references('id')->on('animals')->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('adoption_requests');
    }
};
