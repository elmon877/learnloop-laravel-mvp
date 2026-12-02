<?php

namespace Database\Seeders;

use App\Models\Availability;
use App\Models\Course;
use App\Models\MentorSession;
use App\Models\User;
use App\Models\UserSkill;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $prog = Course::create(['code' => 'IF101', 'name' => 'Pemrograman Dasar']);
        $calc = Course::create(['code' => 'MA102', 'name' => 'Kalkulus']);
        $db   = Course::create(['code' => 'IF201', 'name' => 'Basis Data']);

        // Admin / Kaprodi
        User::create([
            'name' => 'Admin Kaprodi Ilkom',
            'nim' => 'ADMIN01',
            'email' => 'admin@ubbg.ac.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_verified_mentor' => true,
        ]);

        // Mahasiswa A: Jago Pemrograman, Butuh Kalkulus
        $andi = User::create([
            'name' => 'Andi Pratama',
            'nim' => '25210001',
            'email' => 'andi@ubbg.ac.id',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);
        UserSkill::create(['user_id' => $andi->id, 'course_id' => $prog->id, 'type' => 'mastered', 'grade' => 'A']);
        UserSkill::create(['user_id' => $andi->id, 'course_id' => $calc->id, 'type' => 'needed']);
        Availability::create(['user_id' => $andi->id, 'day_of_week' => 'Senin', 'start_time' => '14:00', 'end_time' => '17:00']);

        // Mahasiswa B: Jago Kalkulus, Butuh Pemrograman (Mutual Match dengan Andi!)
        $budi = User::create([
            'name' => 'Budi Santoso',
            'nim' => '25210002',
            'email' => 'budi@ubbg.ac.id',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);
        UserSkill::create(['user_id' => $budi->id, 'course_id' => $calc->id, 'type' => 'mastered', 'grade' => 'A-']);
        UserSkill::create(['user_id' => $budi->id, 'course_id' => $prog->id, 'type' => 'needed']);
        Availability::create(['user_id' => $budi->id, 'day_of_week' => 'Senin', 'start_time' => '15:00', 'end_time' => '18:00']);

        // Mentor Terverifikasi (Basis Data)
        $sari = User::create([
            'name' => 'Sari Rahmawati (Mentor)',
            'nim' => '23210010',
            'email' => 'sari@ubbg.ac.id',
            'password' => Hash::make('password'),
            'role' => 'mentor',
            'is_verified_mentor' => true,
        ]);
        UserSkill::create(['user_id' => $sari->id, 'course_id' => $db->id, 'type' => 'mastered', 'grade' => 'A']);

        MentorSession::create([
            'mentor_id' => $sari->id,
            'course_id' => $db->id,
            'topic' => 'Bedah Studi Kasus ERD & Normalisasi (80% Praktik, 20% Teori)',
            'location' => 'Perpustakaan UBBG Lantai 2 - Meja Diskusi B',
            'session_date' => now()->addDays(2)->toDateString(),
            'start_time' => '15:30',
            'end_time' => '17:00',
            'max_quota' => 5,
        ]);
    }
}
