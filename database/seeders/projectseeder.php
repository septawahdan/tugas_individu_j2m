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
            'image' => 'monyet.jpg',
            'status' => 'in project',
        ],
         [
            'title' => 'sistem informasi akademik',
            'description' => 'aplikasi berbasis wab untuk pengelolaan data mahasiswa,
            jadwal kuliah',
            'teknologi' => 'canggih',
            'image' => 'monyet.jpg',
            'status' => 'in project',
        ],
         [
            'title' => 'sistem informasi akademik',
            'description' => 'aplikasi berbasis wab untuk pengelolaan data mahasiswa,
            jadwal kuliah',
            'teknologi' => 'canggih',
            'image' => 'monyet.jpg',
            'status' => 'in project',
        ],
         [
            'title' => 'sistem informasi akademik',
            'description' => 'aplikasi berbasis wab untuk pengelolaan data mahasiswa,
            jadwal kuliah',
            'teknologi' => 'canggih',
            'image' => 'monyet.jpg',
            'status' => 'in project',
        ],
         [
            'title' => 'sistem informasi akademik',
            'description' => 'aplikasi berbasis wab untuk pengelolaan data mahasiswa,
            jadwal kuliah',
            'teknologi' => 'canggih',
            'image' => 'monyet.jpg',
            'status' => 'in project',
        ],
         [
            'title' => 'sistem informasi akademik',
            'description' => 'aplikasi berbasis wab untuk pengelolaan data mahasiswa,
            jadwal kuliah',
            'teknologi' => 'canggih',
            'image' => 'monyet.jpg',
            'status' => 'in project',
        ],
         [
            'title' => 'sistem informasi akademik',
            'description' => 'aplikasi berbasis wab untuk pengelolaan data mahasiswa,
            jadwal kuliah',
            'teknologi' => 'canggih',
            'image' => 'monyet.jpg',
            'status' => 'in project',
        ],
         [
            'title' => 'sistem informasi akademik',
            'description' => 'aplikasi berbasis wab untuk pengelolaan data mahasiswa,
            jadwal kuliah',
            'teknologi' => 'canggih',
            'image' => 'monyet.jpg',
            'status' => 'in project',
        ],
         [
            'title' => 'sistem informasi akademik',
            'description' => 'aplikasi berbasis wab untuk pengelolaan data mahasiswa,
            jadwal kuliah',
            'teknologi' => 'canggih',
            'image' => 'monyet.jpg',
            'status' => 'in project',
        ],
         [
            'title' => 'sistem informasi akademik',
            'description' => 'aplikasi berbasis wab untuk pengelolaan data mahasiswa,
            jadwal kuliah',
            'teknologi' => 'canggih',
            'image' => 'monyet.jpg',
            'status' => 'in project',
        ],
         [
            'title' => 'sistem informasi akademik',
            'description' => 'aplikasi berbasis wab untuk pengelolaan data mahasiswa,
            jadwal kuliah',
            'teknologi' => 'canggih',
            'image' => 'monyet.jpg',
            'status' => 'in project',
        ],

        ];

    foreach ($projects as $project) {
        Project::create($project);
    }
    }
}
