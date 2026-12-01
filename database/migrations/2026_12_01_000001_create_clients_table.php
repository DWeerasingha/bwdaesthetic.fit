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
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('client_code', 32)->unique();
            $table->string('full_name');
            $table->string('programme', 32)->nullable();
            $table->timestamps();
        });

        Schema::create('admin_counters', function (Blueprint $table) {
            $table->string('key', 64)->primary();
            $table->unsignedBigInteger('value');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_counters');
        Schema::dropIfExists('clients');
    }
};
