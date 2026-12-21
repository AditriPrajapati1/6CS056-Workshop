<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('courses')->delete();
        DB::table('students')->delete();
        DB::table('personal_access_tokens')->delete();
        DB::table('users')->delete();

        if (DB::getDriverName() === 'sqlite') {
            DB::table('sqlite_sequence')
                ->whereIn('name', ['users', 'students', 'courses', 'personal_access_tokens'])
                ->delete();
        }

        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement('ALTER TABLE courses AUTO_INCREMENT = 1');
            DB::statement('ALTER TABLE students AUTO_INCREMENT = 1');
            DB::statement('ALTER TABLE personal_access_tokens AUTO_INCREMENT = 1');
            DB::statement('ALTER TABLE users AUTO_INCREMENT = 1');
        }

        $password = Hash::make('12345678');

        $admin = User::firstOrNew(['email' => (string) config('admin.email')]);
        $admin->forceFill([
            'name' => 'Administrator',
            'role' => 'admin',
            'password' => $password,
        ]);
        $admin->save();

        $adminStudent = Student::firstOrNew(['email' => $admin->email]);
        $adminStudent->forceFill([
            'user_id' => $admin->id,
            'name' => 'Administrator',
            'email' => $admin->email,
            'phone' => '44 7700 900999',
            'address' => 'Training Institute, Central Office',
            'date_of_birth' => '1990-03-15',
        ]);
        $adminStudent->save();

        $students = [
            ['Maya Sharma', 'maya@example.com', '977 9841 234567', '12 Lake View Road, Kathmandu', '2002-04-18'],
            ['Ethan Clark', 'ethan@example.com', '44 7700 900123', '45 Park Street, Bristol', '2001-09-27'],
            ['Priya Patel', 'priya@example.com', '91 98765 43210', '88 Green Avenue, Ahmedabad', '2003-01-12'],
            ['Liam Morgan', 'liam@example.com', '1 202 555 0147', '221 Cedar Lane, Seattle', '2000-06-08'],
            ['Aarav Karki', 'aarav@example.com', '977 9812 345678', '18 Sunrise Colony, Lalitpur', '1999-11-23'],
            ['Sophia Williams', 'sophia@example.com', '44 7700 900456', '10 King Road, Manchester', '2002-02-14'],
            ['Noah Martin', 'noah@example.com', '33 612 345 678', '27 Rue Centrale, Lyon', '2001-07-09'],
            ['Anika Rai', 'anika@example.com', '977 9801 111222', '33 Hill View, Pokhara', '2003-05-30'],
            ['Oliver Brown', 'oliver@example.com', '61 412 345 678', '8 Ocean Drive, Sydney', '2000-12-03'],
            ['Zara Khan', 'zara@example.com', '92 300 1234567', '14 Garden Road, Lahore', '2002-08-21'],
            ['Aisha Gurung', 'aisha.gurung@example.com', '977 9841 111001', '101 Mountain View, Pokhara', '2003-01-10'],
            ['Benjamin Lee', 'benjamin.lee@example.com', '65 8123 4501', '22 Orchard Lane, Singapore', '2001-06-18'],
            ['Camila Rodriguez', 'camila.rodriguez@example.com', '34 612 345 678', '5 Plaza Avenue, Madrid', '2002-09-25'],
            ['Daniel Kim', 'daniel.kim@example.com', '82 10 1234 5678', '18 Han River Road, Seoul', '2000-03-12'],
            ['Emily Wilson', 'emily.wilson@example.com', '44 7700 900811', '31 Garden Street, London', '2003-11-04'],
        ];

        $courseTopics = [
            ['Laravel Fundamentals', 'Build secure Laravel applications with routing, Blade, Eloquent and authentication.', 12, 750.00, 'easy'],
            ['Web Application Security', 'Learn authentication, authorization, validation and secure form handling.', 10, 680.00, 'hard'],
            ['PHP Object-Oriented Programming', 'Use PHP classes, interfaces, inheritance and application design patterns.', 14, 820.00, 'medium'],
            ['Database Design and SQL', 'Design relational schemas and write reliable SQL queries and migrations.', 11, 650.00, 'medium'],
            ['Frontend Web Development', 'Create responsive accessible pages with HTML, CSS and JavaScript.', 16, 780.00, 'medium'],
            ['Software Testing with PHPUnit', 'Write and run feature tests using a separate test database.', 9, 590.00, 'medium'],
            ['REST API Development', 'Build protected REST APIs with validation, resources and Sanctum tokens.', 13, 880.00, 'hard'],
            ['Cybersecurity Essentials', 'Understand common web attacks and defensive application practices.', 12, 920.00, 'hard'],
            ['Git and Team Collaboration', 'Use branches, commits, pull requests and conflict resolution workflows.', 6, 420.00, 'easy'],
            ['Cloud Deployment Basics', 'Configure environments, databases and production application deployments.', 8, 710.00, 'medium'],
        ];

        foreach ($students as $index => $profile) {
            [$name, $email, $phone, $address, $dateOfBirth] = $profile;

            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => $password,
            ]);
            $user->forceFill(['role' => 'user'])->save();

            $student = Student::firstOrNew(['email' => $email]);
            $student->forceFill([
                'user_id' => $user->id,
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'address' => $address,
                'date_of_birth' => $dateOfBirth,
            ]);
            $student->save();

            for ($courseNumber = 1; $courseNumber <= 2; $courseNumber++) {
                $topicIndex = ($index * 2 + $courseNumber - 1) % count($courseTopics);
                [$topic, $description, $duration, $fee, $difficulty] = $courseTopics[$topicIndex];

                $course = Course::firstOrNew([
                    'name' => $topic.' - '.$name,
                    'user_id' => $user->id,
                ]);
                $course->forceFill([
                    'description' => $description,
                    'duration_weeks' => $duration,
                    'fee' => $fee,
                    'difficulty' => $difficulty,
                    'is_active' => $courseNumber === 1,
                    'user_id' => $user->id,
                ]);
                $course->save();
            }
        }
    }
}
