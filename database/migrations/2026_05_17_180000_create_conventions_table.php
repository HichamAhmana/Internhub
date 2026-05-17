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
        Schema::create('conventions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained()->onDelete('cascade');
            $table->string('university_name');
            $table->string('university_representative');
            $table->string('academic_tutor_name');
            $table->string('academic_tutor_email');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('insurance_policy_number')->nullable();
            $table->integer('stipend_amount')->nullable();
            $table->timestamp('student_signed_at')->nullable();
            $table->timestamp('company_signed_at')->nullable();
            $table->timestamp('university_signed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conventions');
    }
};
