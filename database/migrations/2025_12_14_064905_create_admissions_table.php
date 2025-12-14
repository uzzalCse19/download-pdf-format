<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admissions', function (Blueprint $table) {
            $table->id();
            $table->string('unit');
            $table->string('gst_roll');
            $table->string('candidate_name');
            $table->string('father_name');
            $table->string('mother_name');
            $table->string('quota');
            $table->json('pending_bills')->nullable();
            $table->json('paid_bills')->nullable();
            $table->json('subject_choices')->nullable();
            $table->text('payment_instructions')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admissions');
    }
};