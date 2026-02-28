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
        Schema::create('reservation_insurance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')
                ->constrained('reservations')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignId('insurance_plan_id')
                ->constrained('insurance_plans')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->decimal('price_applied', 10, 2)->nullable(); // store snapshot price if needed
            $table->unique(['reservation_id', 'insurance_plan_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservation_insurance');
    }
};
