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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('building_type_id')->constrained()->restrictOnDelete();
            $table->string('name');
            $table->text('short_desc')->nullable();
            $table->text('summary')->nullable();
            $table->string('client')->nullable();
            $table->string('scale')->nullable();
            $table->string('location')->nullable();
            $table->enum('area', [
                'sumatra',
                'jawa',
                'kalimantan',
                'sulawesi',
                'papua',
                'bali',
                'ntb',
                'maluku',
                'batam',
            ])->nullable();
            $table->year('year')->nullable();
            $table->text('scope_of_works')->nullable();
            $table->json('images')->nullable();
            $table->text('details')->nullable();
            $table->enum('status', ['completed', 'ongoing'])->default('completed');
            $table->boolean('is_maintenance')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->boolean('show_at_home')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
