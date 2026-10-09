<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class projectseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $projects = [
        [
            'title' => 'sistem informasi akademik',
            'description' => 'aplikasi berbasis wab untuk pengelolaan data mahasiswa,
            jadwal kuliah',
            'teknologi' => 'canggih',
            'image' => 'project1.jpg',
            'status' => 'in project',
        ],
         [
            'title' => 'sistem informasi akademik',
            'description' => 'aplikasi berbasis wab untuk pengelolaan data mahasiswa,
            jadwal kuliah',
            'teknologi' => 'canggih',
            'image' => 'project2.jpg',
            'status' => 'in project',
        ],
         [
            'title' => 'sistem informasi akademik',
            'description' => 'aplikasi berbasis wab untuk pengelolaan data mahasiswa,
            jadwal kuliah',
            'teknologi' => 'canggih',
            'image' => 'project3.jpg',
            'status' => 'in project',
        ],
         [
            'title' => 'sistem informasi akademik',
            'description' => 'aplikasi berbasis wab untuk pengelolaan data mahasiswa,
            jadwal kuliah',
            'teknologi' => 'canggih',
            'image' => 'project4.jpg',
            'status' => 'in project',
        ],
         [
            'title' => 'sistem informasi akademik',
            'description' => 'aplikasi berbasis wab untuk pengelolaan data mahasiswa,
            jadwal kuliah',
            'teknologi' => 'canggih',
            'image' => 'project5.jpg',
            'status' => 'in project',
        ],
         [
            'title' => 'sistem informasi akademik',
            'description' => 'aplikasi berbasis wab untuk pengelolaan data mahasiswa,
            jadwal kuliah',
            'teknologi' => 'canggih',
            'image' => 'project6.jpg',
            'status' => 'in project',
        ],
         [
            'title' => 'sistem informasi akademik',
            'description' => 'aplikasi berbasis wab untuk pengelolaan data mahasiswa,
            jadwal kuliah',
            'teknologi' => 'canggih',
            'image' => 'project7.jpg',
            'status' => 'in project',
        ],
         [
            'title' => 'sistem informasi akademik',
            'description' => 'aplikasi berbasis wab untuk pengelolaan data mahasiswa,
            jadwal kuliah',
            'teknologi' => 'canggih',
            'image' => 'project8.jpg',
            'status' => 'in project',
        ],
         [
            'title' => 'sistem informasi akademik',
            'description' => 'aplikasi berbasis wab untuk pengelolaan data mahasiswa,
            jadwal kuliah',
            'teknologi' => 'canggih',
            'image' => 'project9.jpg',
            'status' => 'in project',
        ],
         [
            'title' => 'sistem informasi akademik',
            'description' => 'aplikasi berbasis wab untuk pengelolaan data mahasiswa,
            jadwal kuliah',
            'teknologi' => 'canggih',
            'image' => 'project10.jpg',
            'status' => 'in project',
        ],
         [
            'title' => 'sistem informasi akademik',
            'description' => 'aplikasi berbasis wab untuk pengelolaan data mahasiswa,
            jadwal kuliah',
            'teknologi' => 'canggih',
            'image' => 'project10.jpg',
            'status' => 'in project',
        ],

        ];

    foreach ($projects as $project) {
        Project::create($project);
    }
    }
}
