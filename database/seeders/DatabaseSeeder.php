<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $manager = User::create([
            'name'       => 'Manager Admin',
            'email'      => 'manager@rsat.local',
            'password'   => Hash::make('password'),
            'role'       => 'MANAGER',
            'department' => 'Management',
            'position'   => 'Project Manager',
            'level'      => 'Senior',
        ]);

        $staff1 = User::create([
            'name'       => 'Alice Staff',
            'email'      => 'alice@rsat.local',
            'password'   => Hash::make('password'),
            'role'       => 'STAFF',
            'department' => 'Engineering',
            'position'   => 'Developer',
            'level'      => 'Mid',
        ]);

        $staff2 = User::create([
            'name'       => 'Bob Staff',
            'email'      => 'bob@rsat.local',
            'password'   => Hash::make('password'),
            'role'       => 'STAFF',
            'department' => 'Engineering',
            'position'   => 'Designer',
            'level'      => 'Junior',
        ]);

        $project = Project::create([
            'name'        => 'RSAT Launch',
            'description' => 'Internal project tracker deployment.',
            'start_date'  => now(),
            'end_date'    => now()->addMonths(3),
            'status'      => 'ACTIVE',
            'created_by'  => $manager->id,
        ]);

        $tasks = [
            ['title' => 'Setup server environment', 'status' => 'DONE',  'priority' => 'HIGH',   'task_order' => 1],
            ['title' => 'Configure database',        'status' => 'DOING', 'priority' => 'HIGH',   'task_order' => 2],
            ['title' => 'Build Kanban UI',           'status' => 'TO_DO', 'priority' => 'MEDIUM', 'task_order' => 3],
            ['title' => 'Write user documentation',  'status' => 'TO_DO', 'priority' => 'LOW',    'task_order' => 4],
        ];

        foreach ($tasks as $i => $data) {
            $task = Task::create(array_merge($data, [
                'project_id'  => $project->id,
                'description' => 'Auto-seeded task.',
                'due_date'    => now()->addDays(($i + 1) * 7),
                'created_by'  => $manager->id,
            ]));
            $task->assignees()->attach([$staff1->id, $staff2->id]);
        }
    }
}
