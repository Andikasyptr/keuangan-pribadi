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
    Schema::create('transfers', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->foreignId('from_wallet_id')->constrained('wallets')->restrictOnDelete();
        $table->foreignId('to_wallet_id')->constrained('wallets')->restrictOnDelete();
        $table->decimal('amount', 15, 2);
        $table->decimal('fee', 15, 2)->default(0);
        $table->foreignId('fee_transaction_id')->nullable()->constrained('transactions')->nullOnDelete();
        $table->enum('kind', ['transfer', 'withdrawal'])->default('transfer');
        $table->date('transfer_date');
        $table->string('note')->nullable();
        $table->timestamps();
        $table->index(['user_id', 'transfer_date']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transfers');
    }
};
