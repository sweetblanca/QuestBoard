
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quest_skills', function (Blueprint $table) {
            $table->id();

            $table->foreignId('quest_id');
            $table->foreignId('skill_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('requirement_type', 20);

            $table->timestamps();

            $table->unique(['quest_id', 'skill_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quest_skills');
    }
};
