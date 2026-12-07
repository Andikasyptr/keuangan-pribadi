<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


use Illuminate\Support\Facades\DB;


return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::table('transactions', function (Blueprint $table) {
        $table->foreignId('wallet_id')->nullable()->after('user_id')->constrained()->nullOnDelete();
    });

    DB::table('users')->orderBy('id')->each(function ($u) {
        $now = now();
        $bankId = DB::table('wallets')->insertGetId([
            'user_id' => $u->id, 'name' => 'Rekening Utama', 'type' => 'bank',
            'opening_balance' => 0, 'color' => '#6366f1', 'created_at' => $now, 'updated_at' => $now,
        ]);
        DB::table('wallets')->insert([
            'user_id' => $u->id, 'name' => 'Cash', 'type' => 'cash',
            'opening_balance' => 0, 'color' => '#f59e0b', 'created_at' => $now, 'updated_at' => $now,
        ]);
        DB::table('transactions')->where('user_id', $u->id)->update(['wallet_id' => $bankId]);
    });
}

};
