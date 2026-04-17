<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AppDataSeeder extends Seeder
{
    public function run(): void
    {
        // Admins
        DB::table('admins')->insert([
            [
                'id' => 1,
                'name' => 'Admin User',
                'email' => 'kktuition13@gmail.com',
                'password' => 'kktuition@143',
                'created_at' => '2026-04-03 19:54:37',
                'updated_at' => '2026-04-03 19:54:37'
            ]
        ]);

        // Classes
        DB::table('classes')->insert([
            ['id' => 1, 'class_name' => 'Full Stack Development', 'instructor' => 'santanu Roy', 'instructor_title' => 'Senior Developer @ Meta', 'time_schedule' => '6:00 PM', 'days' => 'Mon/Wed/Fri', 'badge_text' => '🔥 Trending Course', 'seats_status' => 'Limited seats', 'icon' => '<i class="fas fa-laptop-code text-purple-400 text-3xl"></i>', 'is_active' => 1, 'created_at' => '2026-03-31 19:32:12', 'updated_at' => '2026-04-08 14:11:03'],
            ['id' => 2, 'class_name' => 'Data Analytics Mastery', 'instructor' => 'Lead Data Scientist', 'instructor_title' => 'Lead Data Scientist', 'time_schedule' => '7:30 PM', 'days' => 'Tue/Thu', 'badge_text' => 'Data Science Live', 'seats_status' => 'All Seats Fillup', 'icon' => '<i class="fas fa-chart-line text-green-400 text-3xl"></i>', 'is_active' => 1, 'created_at' => '2026-03-31 19:32:12', 'updated_at' => '2026-04-08 14:08:54'],
            ['id' => 3, 'class_name' => 'React + Next.js Bootcamp', 'instructor' => 'Senior Frontend Architect', 'instructor_title' => 'Senior Frontend Architect', 'time_schedule' => '5:30 PM', 'days' => 'Daily Workshop', 'badge_text' => 'Frontend  development', 'seats_status' => 'Limited seats', 'icon' => '<i class="fab fa-react text-cyan-400 text-3xl"></i>', 'is_active' => 1, 'created_at' => '2026-03-31 19:32:12', 'updated_at' => '2026-04-08 14:08:00'],
            ['id' => 4, 'class_name' => 'AI Development', 'instructor' => 'Tamoghana', 'instructor_title' => 'Senior AI developer', 'time_schedule' => '5:30 PM', 'days' => 'Mon/Sun', 'badge_text' => 'Frontend  development', 'seats_status' => 'Limited seats', 'icon' => '<i class="fas fa-robot text-blue-500 text-2xl"></i>', 'is_active' => 1, 'created_at' => '2026-04-06 13:39:41', 'updated_at' => '2026-04-08 14:06:10'],
        ]);

        // Courses
        DB::table('courses')->insert([
            ['id' => 1, 'course_name' => 'Web Development', 'description' => 'HTML/CSS, Tailwind, React, Next.js, Full Stack MERN, Git & Deployment', 'technologies' => 'React.js, TypeScript, Tailwind, Node.js', 'icon' => '', 'is_active' => 1, 'created_at' => '2026-03-31 19:47:19', 'updated_at' => '2026-03-31 19:47:19'],
            ['id' => 2, 'course_name' => 'Backend Development', 'description' => 'Node.js, Express, Java Spring Boot, Django, Laravel, REST API, Microservices', 'technologies' => 'Node.js, Express, Spring Boot, Laravel', 'icon' => '', 'is_active' => 1, 'created_at' => '2026-03-31 19:47:19', 'updated_at' => '2026-03-31 19:47:19'],
            ['id' => 3, 'course_name' => 'Database Management', 'description' => 'MySQL, PostgreSQL, MongoDB, Firebase, Data Modeling, Oracle', 'technologies' => 'MySQL, PostgreSQL, MongoDB, Redis', 'icon' => '', 'is_active' => 1, 'created_at' => '2026-03-31 19:47:19', 'updated_at' => '2026-03-31 19:47:19'],
            ['id' => 4, 'course_name' => 'Data Analytics & BI', 'description' => 'Advanced Excel, Python (Pandas), Power BI, Tableau, Business Intelligence', 'technologies' => 'Python, Pandas, Power BI, Tableau', 'icon' => '', 'is_active' => 1, 'created_at' => '2026-03-31 19:47:19', 'updated_at' => '2026-03-31 19:47:19'],
            ['id' => 5, 'course_name' => 'AI & Machine Learning', 'description' => 'Python for AI, Deep Learning, NLP, Computer Vision, Gen AI', 'technologies' => 'Python, TensorFlow, PyTorch, Scikit-learn', 'icon' => '', 'is_active' => 1, 'created_at' => '2026-03-31 19:47:19', 'updated_at' => '2026-03-31 19:47:19'],
            ['id' => 6, 'course_name' => 'Cyber Security', 'description' => 'Ethical Hacking, Network Security, Pen Testing, Security Auditing', 'technologies' => 'Kali Linux, Wireshark, Metasploit', 'icon' => '', 'is_active' => 1, 'created_at' => '2026-03-31 19:47:19', 'updated_at' => '2026-03-31 19:47:19'],
            ['id' => 7, 'course_name' => 'Cloud & DevOps', 'description' => 'AWS, Azure, Docker, Kubernetes, CI/CD, Jenkins, GCP', 'technologies' => 'AWS, Docker, Kubernetes, Jenkins', 'icon' => '', 'is_active' => 1, 'created_at' => '2026-03-31 19:47:19', 'updated_at' => '2026-03-31 19:47:19'],
            ['id' => 8, 'course_name' => 'Mobile App Development', 'description' => 'Android, iOS, React Native, Flutter, App Deployment', 'technologies' => 'React Native, Flutter, Kotlin, Swift', 'icon' => '', 'is_active' => 1, 'created_at' => '2026-03-31 19:47:19', 'updated_at' => '2026-03-31 19:47:19'],
            ['id' => 9, 'course_name' => 'Game Development', 'description' => 'Unity (C#), Unreal Engine, 2D/3D, AR/VR basics', 'technologies' => 'Unity, C#, Unreal Engine', 'icon' => '', 'is_active' => 1, 'created_at' => '2026-03-31 19:47:19', 'updated_at' => '2026-03-31 19:47:19'],
            ['id' => 10, 'course_name' => 'UI/UX & Graphic', 'description' => 'Figma, Adobe XD, Prototyping, UX Research, Illustrator', 'technologies' => 'Figma, Adobe XD, Illustrator', 'icon' => '', 'is_active' => 1, 'created_at' => '2026-03-31 19:47:19', 'updated_at' => '2026-03-31 19:47:19'],
            ['id' => 11, 'course_name' => 'Software Engineering', 'description' => 'C/C++, Java, Python, OOP, DSA, System Design', 'technologies' => 'Java, Python, C++, DSA', 'icon' => '', 'is_active' => 1, 'created_at' => '2026-03-31 19:47:19', 'updated_at' => '2026-03-31 19:47:19'],
            ['id' => 12, 'course_name' => 'Blockchain & Web3', 'description' => 'Ethereum, Solidity, Smart Contracts, DApps, Web3.js', 'technologies' => 'Solidity, Web3.js, Ethereum', 'icon' => '', 'is_active' => 1, 'created_at' => '2026-03-31 19:47:19', 'updated_at' => '2026-03-31 19:47:19'],
            ['id' => 14, 'course_name' => 'Digital Marketing', 'description' => 'SEO, Google Ads, Social Media, Email Marketing, Analytics', 'technologies' => 'SEO, Google Analytics, Social Media', 'icon' => '', 'is_active' => 1, 'created_at' => '2026-03-31 19:47:19', 'updated_at' => '2026-03-31 19:47:19'],
            ['id' => 15, 'course_name' => 'Career & Job Prep', 'description' => 'Resume Building, Mock Interviews, LinkedIn, Aptitude, Freelancing', 'technologies' => 'Interview Prep, Resume, LinkedIn', 'icon' => '<i class="fas fa-briefcase"></i>', 'is_active' => 1, 'created_at' => '2026-03-31 19:47:19', 'updated_at' => '2026-04-08 14:27:24'],
            ['id' => 16, 'course_name' => 'AI Development', 'description' => 'Learn Best practices', 'technologies' => 'Python', 'icon' => '<i class="fas fa-brain text-purple-400 text-3xl"></i>', 'is_active' => 1, 'created_at' => '2026-04-06 14:00:51', 'updated_at' => '2026-04-08 14:23:32'],
        ]);
    }
}
