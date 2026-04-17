<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->timestamps();
        });

        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->string('roll_number', 10);
            $table->string('session_id')->nullable();
            $table->string('session_name');
            $table->string('qr_token_used')->nullable();
            $table->text('qr_data')->nullable();
            $table->date('attendance_date');
            $table->time('attendance_time');
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });

        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->string('class_name');
            $table->string('instructor');
            $table->string('instructor_title');
            $table->string('time_schedule');
            $table->string('days');
            $table->string('badge_text')->nullable();
            $table->string('seats_status');
            $table->string('icon');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('course_name');
            $table->text('description');
            $table->string('technologies', 500);
            $table->string('icon');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('roll_number', 10)->unique();
            $table->string('profile_image')->nullable();
            $table->string('name', 100);
            $table->string('email', 100)->unique();
            $table->string('phone', 20)->nullable();
            $table->string('password');
            $table->string('state', 100);
            $table->string('qr_token')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('trainers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone', 20)->nullable();
            $table->string('specialization')->nullable();
            $table->string('experience', 100)->nullable();
            $table->text('bio')->nullable();
            $table->string('state');
            $table->string('aadhar_number', 20)->nullable();
            $table->string('aadhar_image')->nullable();
            $table->string('pan_number', 20)->nullable();
            $table->string('pan_image')->nullable();
            $table->enum('kyc_status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->string('bank_name')->nullable();
            $table->string('account_holder_name')->nullable();
            $table->string('account_number', 50)->nullable();
            $table->string('confirm_account_number', 50)->nullable();
            $table->string('ifsc_code', 20)->nullable();
            $table->string('upi_id', 100)->nullable();
            $table->string('profile_image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trainers');
        Schema::dropIfExists('students');
        Schema::dropIfExists('courses');
        Schema::dropIfExists('classes');
        Schema::dropIfExists('attendances');
        Schema::dropIfExists('admins');
    }
};
