<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MissingUsersAndExamsSeeder extends Seeder
{
    public function run(): void
    {
        // Get all distinct user_ids from exam_answer
        $userIds = DB::table('exam_answer')
            ->distinct()
            ->pluck('user_id')
            ->filter()
            ->values();

        // Get existing user ids
        $existingUserIds = DB::table('users')->pluck('id')->toArray();

        foreach ($userIds as $userId) {
            if (!in_array($userId, $existingUserIds)) {
                DB::table('users')->insert([
                    'id'         => $userId,
                    'name'       => 'User ' . $userId,
                    'email'      => 'user' . $userId . '@placeholder.com',
                    'password'   => Hash::make('password'),
                    'role'       => 'student',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $this->command->info("Created user ID: $userId");
            }
        }

        // Get all distinct exam_ids from exam_answer
        $examIds = DB::table('exam_answer')
            ->distinct()
            ->pluck('exam_id')
            ->filter()
            ->values();

        // Get existing exam ids
        $existingExamIds = DB::table('exams')->pluck('id')->toArray();

        foreach ($examIds as $examId) {
            if (!in_array($examId, $existingExamIds)) {
                DB::table('exams')->insert([
                    'id'               => $examId,
                    'title'            => 'Exam ' . $examId,
                    'description'      => null,
                    'duration_minutes' => 60,
                    'total_marks'      => 100,
                    'pass_marks'       => 40,
                    'created_by'       => 1,
                    'created_at'       => now(),
                    'updated_at'       => now(),
                ]);
                $this->command->info("Created exam ID: $examId");
            }
        }

        $this->command->info('Done.');
    }
}
