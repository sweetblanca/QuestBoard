
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Wallet balance must never be negative.
        DB::statement("
            ALTER TABLE wallets
            ADD CONSTRAINT wallets_balance_non_negative
            CHECK (balance >= 0)
        ");

        // Quest rewards must never be negative.
        DB::statement("
            ALTER TABLE quests
            ADD CONSTRAINT quests_proposed_reward_non_negative
            CHECK (proposed_reward >= 0)
        ");

        DB::statement("
            ALTER TABLE quests
            ADD CONSTRAINT quests_approved_reward_non_negative
            CHECK (approved_reward IS NULL OR approved_reward >= 0)
        ");

        // Restrict quest ranks.
        DB::statement("
            ALTER TABLE quests
            ADD CONSTRAINT quests_rank_valid
            CHECK (rank IN ('E', 'D', 'C', 'B', 'A', 'S', 'SS'))
        ");

        // Restrict quest modes.
        DB::statement("
            ALTER TABLE quests
            ADD CONSTRAINT quests_mode_valid
            CHECK (mode IN ('competitive', 'standard'))
        ");

        // Restrict quest statuses.
        DB::statement("
            ALTER TABLE quests
            ADD CONSTRAINT quests_status_valid
            CHECK (status IN (
                'draft',
                'pending_approval',
                'published',
                'in_progress',
                'review',
                'revision',
                'completed',
                'rejected'
            ))
        ");

        // Attachment file size cannot be negative.
        DB::statement("
            ALTER TABLE quest_attachments
            ADD CONSTRAINT quest_attachments_file_size_non_negative
            CHECK (file_size >= 0)
        ");

        // Indexes for common lookups.
        DB::statement("
            CREATE INDEX quests_requester_id_index
            ON quests (requester_id)
        ");

        DB::statement("
            CREATE INDEX quests_status_index
            ON quests (status)
        ");

        DB::statement("
            CREATE INDEX quest_attachments_quest_id_index
            ON quest_attachments (quest_id)
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("DROP INDEX IF EXISTS quests_requester_id_index");
        DB::statement("DROP INDEX IF EXISTS quests_status_index");
        DB::statement("DROP INDEX IF EXISTS quest_attachments_quest_id_index");

        DB::statement("
            ALTER TABLE quest_attachments
            DROP CONSTRAINT IF EXISTS quest_attachments_file_size_non_negative
        ");

        DB::statement("
            ALTER TABLE quests
            DROP CONSTRAINT IF EXISTS quests_status_valid
        ");

        DB::statement("
            ALTER TABLE quests
            DROP CONSTRAINT IF EXISTS quests_mode_valid
        ");

        DB::statement("
            ALTER TABLE quests
            DROP CONSTRAINT IF EXISTS quests_rank_valid
        ");

        DB::statement("
            ALTER TABLE quests
            DROP CONSTRAINT IF EXISTS quests_approved_reward_non_negative
        ");

        DB::statement("
            ALTER TABLE quests
            DROP CONSTRAINT IF EXISTS quests_proposed_reward_non_negative
        ");

        DB::statement("
            ALTER TABLE wallets
            DROP CONSTRAINT IF EXISTS wallets_balance_non_negative
        ");
    }
};
