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
    Schema::create('subscriptions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->string('name');
        $table->unsignedBigInteger('amount');
        $table->string('billing_cycle');            // weekly|monthly|quarterly|yearly
        $table->date('next_billing_date');
        $table->string('category')->nullable();
        $table->string('status')->default('active'); // active|paused|cancelled
        $table->unsignedTinyInteger('remind_days_before')->default(3);
        $table->text('notes')->nullable();
        $table->timestamps();

        $table->index(['user_id', 'status', 'next_billing_date']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
