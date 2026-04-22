<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id('employee_id');
            $table->string('employee_code')->unique();
            $table->unsignedBigInteger('department_id');
            $table->unsignedBigInteger('designation_id');
            $table->unsignedBigInteger('government_id');
            $table->unsignedBigInteger('social_media_id')->nullable();
            $table->string('profile_picture')->nullable();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('middle_name');
            $table->string('nick_name')->nullable();
            $table->integer('age');
            $table->string('gender');
            $table->string('email_address')->nullable();
            $table->string('provincial_address');
            $table->string('zip_code');
            $table->string('contact_number')->nullable();
            $table->date('birth_date')->nullable();
            $table->string('birth_place')->nullable();
            $table->string('educational_attainment');
            $table->string('course');
            $table->date('hired_date');
            $table->date('regulation_date')->nullable();
            $table->date('resign_date')->nullable();
            $table->string('employee_status');
            $table->decimal('salary_rate_daily', 10, 2);
            $table->timestamps();

            $table->foreign('department_id')->references('department_id')->on('departments')->onDelete('cascade');
            $table->foreign('designation_id')->references('designation_id')->on('designations')->onDelete('cascade');
            $table->foreign('government_id')->references('government_id')->on('governments')->onDelete('cascade');
            // social_media_id FK is added in migration 000006 after social_medias table is created
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
