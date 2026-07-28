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
        Schema::create('classrooms', function (Blueprint $table) {
            $table->id();
            $table->integer('grade'); // 10, 11, 12
            $table->string('name');   // A, B, RPL 1, etc.
            $table->unique(['grade', 'name']);
            $table->timestamps();
        });

        Schema::table('students', function (Blueprint $table) {
            $table->foreignId('classroom_id')->nullable()->after('user_id')->constrained()->nullOnDelete();
        });

        // Migrate existing students data
        $students = DB::table('students')->get();
        foreach ($students as $student) {
            $classStr = trim($student->class);
            if (empty($classStr)) {
                continue;
            }

            $grade = 10;
            $name = $classStr;

            // Match roman numerals or numeric grade prefixes
            if (preg_match('/^(XII|XI|X|12|11|10)\s+(.+)$/i', $classStr, $matches)) {
                $gradeStr = strtoupper($matches[1]);
                $name = trim($matches[2]);

                if ($gradeStr === 'X' || $gradeStr === '10') {
                    $grade = 10;
                } elseif ($gradeStr === 'XI' || $gradeStr === '11') {
                    $grade = 11;
                } elseif ($gradeStr === 'XII' || $gradeStr === '12') {
                    $grade = 12;
                }
            } else {
                if (strcasecmp($classStr, 'Umum') === 0) {
                    $grade = 10;
                    $name = 'Umum';
                }
            }

            $classroomId = DB::table('classrooms')->where('grade', $grade)->where('name', $name)->value('id');
            if (!$classroomId) {
                $classroomId = DB::table('classrooms')->insertGetId([
                    'grade' => $grade,
                    'name' => $name,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('students')->where('id', $student->id)->update([
                'classroom_id' => $classroomId,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropForeign(['classroom_id']);
            $table->dropColumn('classroom_id');
        });

        Schema::dropIfExists('classrooms');
    }
};
