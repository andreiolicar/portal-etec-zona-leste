<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_profile_id')->constrained()->restrictOnDelete();
            $table->foreignId('professor_id')->constrained('users')->restrictOnDelete();
            $table->unsignedTinyInteger('bimester');
            $table->string('concept', 2);
            $table->text('observation')->nullable();
            $table->timestamps();

            // One student profile may receive only one concept for each bimester.
            $table->unique(['student_profile_id', 'bimester']);
        });

        DB::statement("
            CREATE TRIGGER grades_values_insert_check
            BEFORE INSERT ON grades
            WHEN NEW.bimester NOT BETWEEN 1 AND 4 OR NEW.concept NOT IN ('I', 'R', 'B', 'MB')
            BEGIN
                SELECT RAISE(ABORT, 'invalid grade values');
            END
        ");

        DB::statement("
            CREATE TRIGGER grades_values_update_check
            BEFORE UPDATE OF bimester, concept ON grades
            WHEN NEW.bimester NOT BETWEEN 1 AND 4 OR NEW.concept NOT IN ('I', 'R', 'B', 'MB')
            BEGIN
                SELECT RAISE(ABORT, 'invalid grade values');
            END
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('DROP TRIGGER IF EXISTS grades_values_insert_check');
        DB::statement('DROP TRIGGER IF EXISTS grades_values_update_check');

        Schema::dropIfExists('grades');
    }
};
