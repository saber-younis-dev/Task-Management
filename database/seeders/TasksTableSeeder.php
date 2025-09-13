<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Task;
use App\Models\User;

class TasksTableSeeder extends Seeder
{
    public function run()
    {
        $users = User::all();
        $admin = User::where('role', 'admin')->first();
        
        if (!$admin) {
            $this->command->error('No admin user found. Please run UsersTableSeeder first.');
            return;
        }

        $tasks = [
            [
                'title' => 'Design new landing page',
                'description' => 'Create a modern and responsive landing page for our new product launch. Include hero section, features, testimonials, and call-to-action buttons.',
                'status' => 'Pending',
                'assigned_to' => $users->where('role', 'user')->random()->id,
                'created_by' => $admin->id,
            ],
            [
                'title' => 'Implement user authentication',
                'description' => 'Set up secure user authentication system with login, registration, password reset, and email verification features.',
                'status' => 'In Progress',
                'assigned_to' => $users->where('role', 'user')->random()->id,
                'created_by' => $admin->id,
            ],
            [
                'title' => 'Database optimization',
                'description' => 'Optimize database queries and add proper indexing to improve application performance. Review and optimize slow queries.',
                'status' => 'Completed',
                'assigned_to' => $users->where('role', 'user')->random()->id,
                'created_by' => $admin->id,
            ],
            [
                'title' => 'API documentation',
                'description' => 'Create comprehensive API documentation using OpenAPI/Swagger. Include examples, error codes, and authentication details.',
                'status' => 'Pending',
                'assigned_to' => $users->where('role', 'user')->random()->id,
                'created_by' => $admin->id,
            ],
            [
                'title' => 'Mobile app testing',
                'description' => 'Conduct thorough testing of the mobile application on different devices and operating systems. Document bugs and issues.',
                'status' => 'In Progress',
                'assigned_to' => $users->where('role', 'user')->random()->id,
                'created_by' => $admin->id,
            ],
            [
                'title' => 'Security audit',
                'description' => 'Perform comprehensive security audit of the application. Check for vulnerabilities, implement security best practices.',
                'status' => 'Pending',
                'assigned_to' => $users->where('role', 'user')->random()->id,
                'created_by' => $admin->id,
            ],
            [
                'title' => 'Performance monitoring setup',
                'description' => 'Set up application performance monitoring tools and dashboards. Configure alerts for critical metrics.',
                'status' => 'Completed',
                'assigned_to' => $users->where('role', 'user')->random()->id,
                'created_by' => $admin->id,
            ],
            [
                'title' => 'User feedback analysis',
                'description' => 'Analyze user feedback from surveys and support tickets. Create actionable insights and improvement recommendations.',
                'status' => 'Pending',
                'assigned_to' => $users->where('role', 'user')->random()->id,
                'created_by' => $admin->id,
            ],
            [
                'title' => 'Deployment automation',
                'description' => 'Set up CI/CD pipeline for automated testing and deployment. Configure staging and production environments.',
                'status' => 'In Progress',
                'assigned_to' => $users->where('role', 'user')->random()->id,
                'created_by' => $admin->id,
            ],
            [
                'title' => 'Code review process',
                'description' => 'Establish code review guidelines and process. Train team members on best practices and set up review tools.',
                'status' => 'Completed',
                'assigned_to' => $users->where('role', 'user')->random()->id,
                'created_by' => $admin->id,
            ],
        ];

        foreach ($tasks as $taskData) {
            Task::create($taskData);
        }

        $this->command->info('Created ' . count($tasks) . ' sample tasks successfully!');
    }
}
