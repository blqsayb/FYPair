<?php

namespace Database\Seeders;

use App\Enums\CourseCode;
use App\Enums\Role;
use App\Models\SupervisorProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $coordinator = User::create([
            'name' => 'Dr. Normala binti Kassim',
            'email' => 'coordinator@uitm.edu.my',
            'password' => Hash::make('password'),
            'role' => Role::Coordinator,
            'staff_or_student_id' => 'NOR-1987-0001',
            'email_notifications_enabled' => true,
        ]);

        $supervisors = [
            [
                'name' => 'Dr. Ahmad Faizal bin Osman',
                'email' => 'faizal@uitm.edu.my',
                'staff_id' => 'AFO-1990-0002',
                'expertise' => 'machine learning, deep learning, computer vision, image classification',
                'interests' => 'Convolutional neural networks for agriculture, medical image analysis, transfer learning',
                'bio' => 'Senior lecturer specialising in applied computer vision. Currently supervises projects on plant disease detection and OCR systems.',
                'capacity' => 6, 'load' => 0,
            ],
            [
                'name' => 'Dr. Siti Aisyah binti Rahman',
                'email' => 'aisyah@uitm.edu.my',
                'staff_id' => 'SAR-1992-0003',
                'expertise' => 'cybersecurity, network security, intrusion detection, penetration testing',
                'interests' => 'Machine learning for intrusion detection, IoT security, web application security assessment',
                'bio' => 'Focuses on practical network defence. Past supervisees built IDS tools and secure messaging prototypes.',
                'capacity' => 5, 'load' => 0,
            ],
            [
                'name' => 'Ts. Muhammad Hafiz bin Jamil',
                'email' => 'hafiz@uitm.edu.my',
                'staff_id' => 'MHJ-1995-0004',
                'expertise' => 'internet of things, embedded systems, smart home, sensor networks',
                'interests' => 'Low-power IoT monitoring, MQTT-based systems, smart agriculture sensors',
                'bio' => 'Handles hardware-software integration projects. Students should expect prototype builds.',
                'capacity' => 4, 'load' => 0,
            ],
            [
                'name' => 'Dr. Lim Wei Chong',
                'email' => 'weichong@uitm.edu.my',
                'staff_id' => 'LWC-1991-0005',
                'expertise' => 'data analytics, business intelligence, data visualization, predictive analytics',
                'interests' => 'Dashboards for SME decision support, churn prediction, sales forecasting',
                'bio' => 'Applied analytics with industry datasets. Prefers projects with real data partners.',
                'capacity' => 5, 'load' => 0,
            ],
            [
                'name' => 'Ts. Nurul Huda binti Abdullah',
                'email' => 'nurulhuda@uitm.edu.my',
                'staff_id' => 'NHA-1993-0006',
                'expertise' => 'software engineering, web application development, agile, system analysis',
                'interests' => 'Web-based management systems, requirements engineering, software quality',
                'bio' => 'Supervises full-stack web systems. Emphasises documentation and testing.',
                'capacity' => 6, 'load' => 0,
            ],
            [
                'name' => 'Dr. Farah Nadia binti Rosli',
                'email' => 'farahnadia@uitm.edu.my',
                'staff_id' => 'FNR-1996-0007',
                'expertise' => 'human computer interaction, usability evaluation, user experience, accessibility',
                'interests' => 'Mobile app UX for elderly users, eye-tracking studies, design thinking',
                'bio' => 'Runs the usability lab. Projects involve user studies and prototype evaluation.',
                'capacity' => 4, 'load' => 0,
            ],
            [
                'name' => 'Ts. Gopal a/l Krishnan',
                'email' => 'gopal@uitm.edu.my',
                'staff_id' => 'GPK-1989-0008',
                'expertise' => 'computer networks, network management, cloud computing, virtualization',
                'interests' => 'SDN troubleshooting, network monitoring tools, hybrid cloud deployment',
                'bio' => 'Network infrastructure projects with lab-based experimentation.',
                'capacity' => 5, 'load' => 0,
            ],
            [
                'name' => 'Dr. Zulkifli bin Ahmad Tarmizi',
                'email' => 'zulkifli@uitm.edu.my',
                'staff_id' => 'ZAT-1988-0009',
                'expertise' => 'fintech, blockchain, cryptocurrency, smart contracts, e-wallet security',
                'interests' => 'Blockchain for supply chain traceability, decentralized applications, payment fraud detection',
                'bio' => 'Fintech-focused projects. Requires strong analytical background.',
                'capacity' => 3, 'load' => 0,
            ],
        ];

        foreach ($supervisors as $s) {
            $user = User::create([
                'name' => $s['name'],
                'email' => $s['email'],
                'password' => Hash::make('password'),
                'role' => Role::Supervisor,
                'staff_or_student_id' => $s['staff_id'],
                'email_notifications_enabled' => true,
            ]);

            SupervisorProfile::create([
                'user_id' => $user->id,
                'expertise_areas' => $s['expertise'],
                'research_interests' => $s['interests'],
                'bio' => $s['bio'],
                'max_capacity' => $s['capacity'],
                'current_load' => $s['load'],
            ]);
        }

        $students = [
            ['name' => 'Nur Amira binti Hamdan', 'id' => '2023844236', 'program' => 'CS230 - Bachelor of Computer Science (Hons.)', 'stage' => CourseCode::CSP600],
            ['name' => 'Danish Imran bin Yusof', 'id' => '2023127854', 'program' => 'CS266 - Bachelor of Information Technology (Hons.) Information Systems Engineering', 'stage' => CourseCode::CSP600],
            ['name' => 'Husna binti Ahmad', 'id' => '2022998412', 'email' => '2026258369@student.uitm.edu.my', 'program' => 'CS251 - Bachelor of Computer Science (Hons.) Netcentric Computing', 'stage' => CourseCode::CSP650],
            ['name' => 'Aiman Zulkarnain bin Roslan', 'id' => '2023105238', 'email' => '2023105238@student.uitm.edu.my', 'program' => 'CS253 - Bachelor of Computer Science (Hons.) Multimedia Computing', 'stage' => CourseCode::CSP600],
            ['name' => 'Priya Darshini d/o Rajan', 'id' => '2022456719', 'program' => 'CS255 - Bachelor of Computer Science (Hons.) Data Communication and Networking', 'stage' => CourseCode::CSP650],
            ['name' => 'Wan Ahmad Faiz bin Wan Karim', 'id' => '2023771245', 'program' => 'CS230 - Bachelor of Computer Science (Hons.)', 'stage' => CourseCode::CSP600],
        ];

        foreach ($students as $i => $s) {
            User::create([
                'name' => $s['name'],
                'email' => $s['email'] ?? strtolower(preg_replace('/[^a-z]+/i', '.', $s['name'])) . '@student.uitm.edu.my',
                'password' => Hash::make('password'),
                'role' => Role::Student,
                'staff_or_student_id' => $s['id'],
                'program' => $s['program'],
                'course_stage' => $s['stage'],
                'email_notifications_enabled' => true,
            ]);
        }
    }
}
