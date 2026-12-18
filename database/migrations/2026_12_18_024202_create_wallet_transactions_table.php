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
        Schema::create('wallet_transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('wallet_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('type', 30);
            $table->decimal('amount', 12, 2);
            $table->string('status', 20)->default('completed');

            $table->string('reference')->nullable();
            $table->text('description')->nullable();

            // Optional link to a quest
            $table->foreignId('quest_id')->nullable();

            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
        DB::statement("
            ALTER TABLE wallet_transactions
            ADD CONSTRAINT wallet_transactions_amount_positive
            CHECK (amount > 0)
        ");

        DB::statement("
            ALTER TABLE wallet_transactions
            ADD CONSTRAINT wallet_transactions_type_valid
            CHECK (type IN (
                'deposit',
                'withdrawal',
                'quest_payment',
                'quest_reward',
                'refund',
                'adjustment_credit',
                'adjustment_debit'
            ))
        ");

        DB::statement("
            ALTER TABLE wallet_transactions
            ADD CONSTRAINT wallet_transactions_status_valid
            CHECK (status IN (
                'pending',
                'completed',
                'failed',
                'rejected'
            ))
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wallet_transactions');
    }
};
