<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('semesters', function (Blueprint $table) {

            // Create the replacement unique index first.
            // Its first column also supports the academic session foreign key.
            $table->unique(
                ['academic_session_id', 'name'],
                'semesters_session_name_unique'
            );

            // Remove the old unique index.
            $table->dropUnique(
                'semesters_academic_session_id_code_unique'
            );

            // Remove the semester code column.
            $table->dropColumn('code');
        });
    }

    public function down(): void
    {
        Schema::table('semesters', function (Blueprint $table) {

            // Restore the code column.
            $table->string('code', 30)->nullable();

            // Restore the original unique constraint.
            $table->unique(
                ['academic_session_id', 'code'],
                'semesters_academic_session_id_code_unique'
            );

            // Remove the replacement constraint.
            $table->dropUnique('semesters_session_name_unique');
        });
    }
};
