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
        Schema::table('product_classifications', function (Blueprint $table) {
            $table->foreignId('product_list_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();
            $table->string('brochure_link')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_classifications', function (Blueprint $table) {
            $table->dropForeign(['product_list_id']);
            $table->dropColumn('product_list_id');
            $table->dropColumn('brochure_link');
        });
    }
};
