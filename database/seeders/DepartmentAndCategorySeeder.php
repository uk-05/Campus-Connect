<?php

namespace Database\Seeders;

use App\Models\ComplaintCategory;
use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentAndCategorySeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            [
                'department_name' => 'Cafeteria Administration',
                'slug' => 'cafeteria',
                'icon' => 'fa-utensils',
                'description' => 'Handles campus dining, food quality, hygiene, pricing, variety, and cafeteria staff service.',
                'categories' => [
                    'Poor food quality or hygiene',
                    'High food prices',
                    'Limited food variety',
                    'Unprofessional staff behaviour or poor service',
                ],
            ],
            [
                'department_name' => 'Library Administration',
                'slug' => 'library',
                'icon' => 'fa-book-open',
                'description' => 'Handles library books, learning resources, staff availability, opening hours, and study spaces.',
                'categories' => [
                    'Insufficient or outdated books and learning resources',
                    'Librarian availability or staff behaviour',
                    'Library opening and closing hours',
                    'Insufficient seating or study space',
                ],
            ],
            [
                'department_name' => 'Laboratory / IT Administration',
                'slug' => 'laboratory-it',
                'icon' => 'fa-laptop-code',
                'description' => 'Handles computer labs, internet connectivity, projectors, multimedia equipment, and campus software.',
                'categories' => [
                    'Non-functional computers',
                    'Internet connectivity issues',
                    'Projector or multimedia equipment problems',
                    'Missing or unavailable software',
                ],
            ],
            [
                'department_name' => 'Teaching / Academic Administration',
                'slug' => 'teaching-academic',
                'icon' => 'fa-chalkboard-user',
                'description' => 'Handles lecture punctuality, learning materials, teaching clarity, and classroom management.',
                'categories' => [
                    'Teachers arriving late to lectures',
                    'Unavailability of lecture notes or learning materials',
                    'Inadequate explanation of course topics',
                    'Classroom management or discipline issues',
                ],
            ],
        ];

        foreach ($departments as $data) {
            $department = Department::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'department_name' => $data['department_name'],
                    'icon' => $data['icon'],
                    'description' => $data['description'],
                ]
            );

            foreach ($data['categories'] as $categoryName) {
                ComplaintCategory::updateOrCreate(
                    [
                        'department_id' => $department->id,
                        'category_name' => $categoryName,
                    ],
                    [
                        'description' => "Complaints related to: {$categoryName}.",
                    ]
                );
            }
        }
    }
}
