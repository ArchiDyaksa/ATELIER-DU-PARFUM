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
        Schema::table('perfumes', function (Blueprint $table) {
            $table->text('top_notes')->nullable()->change();
            $table->text('heart_notes')->nullable()->change();
            $table->text('base_notes')->nullable()->change();
            $table->text('main_accords')->nullable()->change();
        });

        Schema::table('wishlists', function (Blueprint $table) {
            $table->text('target_notes')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('perfumes', function (Blueprint $table) {
            $table->string('top_notes')->nullable()->change();
            $table->string('heart_notes')->nullable()->change();
            $table->string('base_notes')->nullable()->change();
            $table->string('main_accords')->nullable()->change();
        });

        Schema::table('wishlists', function (Blueprint $table) {
            $table->string('target_notes')->nullable()->change();
        });
    }
};
