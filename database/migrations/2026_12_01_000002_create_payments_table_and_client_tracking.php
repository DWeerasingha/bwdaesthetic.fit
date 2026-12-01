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
        Schema::table('clients', function (Blueprint $table) {
            $table->string('whatsapp_number', 32)->nullable()->after('programme');
            $table->string('status', 32)->default('new_registered')->after('whatsapp_number');
            $table->unsignedInteger('current_month')->default(0)->after('status');
            $table->unsignedInteger('months_paid')->default(0)->after('current_month');
            $table->date('month_started_at')->nullable()->after('months_paid');
            $table->boolean('hevy_added')->default(false)->after('month_started_at');
            $table->boolean('ended_noted')->default(false)->after('hevy_added');
            $table->date('plan_ended_at')->nullable()->after('ended_noted');
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('clients')->cascadeOnDelete();
            $table->unsignedInteger('month_number');
            $table->string('method', 32);
            $table->string('reference_number')->nullable();
            $table->decimal('amount', 10, 2);
            $table->string('bank_name')->nullable();
            $table->date('paid_on');
            $table->boolean('plan_sent')->default(false);
            $table->timestamps();

            $table->unique(['client_id', 'month_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');

        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn([
                'whatsapp_number',
                'status',
                'current_month',
                'months_paid',
                'month_started_at',
                'hevy_added',
                'ended_noted',
                'plan_ended_at',
            ]);
        });
    }
};
