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
        Schema::create('careers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')
                ->constrained()
                ->restrictOnDelete();
            $table->string('position');
            $table->string('slug')->nullable()->unique();
            $table->enum('category', ['fulltime', 'parttime', 'contract', 'internship', 'freelance'])->default('fulltime');
            $table->text('job_description');
            $table->text('qualification');

            $table->enum('level', ['freshgrad', 'junior', 'mid', 'senior'])->default('senior');
            $table->string('minimal_requirement')->nullable();
            $table->enum('work_type', ['remote', 'onsite', 'hybrid'])->default('onsite');
            $table->string('location')->nullable();
            $table->unsignedBigInteger('salary_min')->nullable();
            $table->unsignedBigInteger('salary_max')->nullable();

            $table->date('deadline')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('careers');
    }
};
