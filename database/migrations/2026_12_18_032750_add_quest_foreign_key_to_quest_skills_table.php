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
        Schema::table('quest_skills', function (Blueprint $table) {
            $table->foreign('quest_id')
                ->references('id')
                ->on('quests')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quest_skills', function (Blueprint $table) {
            $table->dropForeign(['quest_id']);
        });
    }
};
