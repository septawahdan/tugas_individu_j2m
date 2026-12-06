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
        $projects = [
            [
                'title' => 'Jok Motor Racing',
                'description' => 'Jok hitam dengan motif jahitan sporty yang memberikan tampilan racing dan karakter kuat pada motor.',
                'teknologi' => 'Pelapis jok hitam dan jahitan bermotif',
                'image' => 'project1.jpg',
                'status' => 'Tersedia',
            ],
            [
                'title' => 'Jok Motor Kulit Sintetis',
                'description' => 'Jok hitam dengan permukaan bertekstur dan desain ramping yang memberikan kesan simpel dan elegan.',
                'teknologi' => 'Kulit sintetis dengan tekstur menarik',
                'image' => 'project2.jpg',
                'status' => 'Tersedia',
            ],
            [
                'title' => 'Jok Custom Jahitan Merah',
                'description' => 'Jok hitam dengan detail jahitan kontras yang menambah kesan sporty dan membuat tampilan motor lebih menarik.',
                'teknologi' => 'Pelapis jok hitam dan jahitan kontras',
                'image' => 'project3.jpg',
                'status' => 'Tersedia',
            ],
            [
                'title' => 'Jok Motor Touring',
                'description' => 'Jok dengan desain sederhana dan permukaan hitam yang cocok untuk motor dengan gaya touring.',
                'teknologi' => 'Busa jok dan pelapis sintetis',
                'image' => 'project4.jpg',
                'status' => 'Tersedia',
            ],
            [
                'title' => 'Jok Motor Model Elegan',
                'description' => 'Jok hitam dengan bentuk ramping dan jahitan rapi untuk menciptakan tampilan motor yang bersih dan elegan.',
                'teknologi' => 'Pelapis hitam dengan jahitan rapi',
                'image' => 'project5.jpg',
                'status' => 'Tersedia',
            ],
            [
                'title' => 'Jok Motor Diamond',
                'description' => 'Jok dengan tekstur dan motif jahitan yang memberikan tampilan lebih sporty serta detail yang menarik.',
                'teknologi' => 'Pelapis jok bermotif diamond',
                'image' => 'project6.jpg',
                'status' => 'Tersedia',
            ],
            [
                'title' => 'Jok Motor Minimalis',
                'description' => 'Jok hitam dengan desain polos dan sederhana yang cocok untuk motor harian dengan tampilan minimalis.',
                'teknologi' => 'Pelapis jok hitam dan desain minimalis',
                'image' => 'project7.jpg',
                'status' => 'Tersedia',
            ],
            [
                'title' => 'Jok Motor Custom Two Tone',
                'description' => 'Jok dengan perpaduan tekstur dan bagian warna berbeda yang membuat tampilan motor lebih unik.',
                'teknologi' => 'Pelapis jok kombinasi dua warna',
                'image' => 'project8.jpg',
                'status' => 'Tersedia',
            ],
            [
                'title' => 'Jok Motor Bordir Custom',
                'description' => 'Jok custom dengan tampilan sporty yang menyatu dengan desain motor dan memberikan karakter tersendiri.',
                'teknologi' => 'Pelapis jok dan detail custom',
                'image' => 'project9.jpg',
                'status' => 'Tersedia',
            ],
            [
                'title' => 'Jok Motor Custom Premium',
                'description' => 'Jok hitam dengan kombinasi tekstur dan detail jahitan yang memberikan kesan premium dan pengerjaan rapi.',
                'teknologi' => 'Pelapis bertekstur dan jahitan custom',
                'image' => 'project10.jpg',
                'status' => 'Tersedia',
            ],
            [
                'title' => 'Jok Motor Custom Eksklusif',
                'description' => 'Jok hitam dengan desain memanjang dan tampilan rapi yang menonjolkan karakter motor.',
                'teknologi' => 'Pelapis hitam dan desain jok custom',
                'image' => 'project11.jpg',
                'status' => 'Tersedia',
            ],
        ];

        foreach ($projects as $project) {
            Project::updateOrCreate(
                ['image' => $project['image']],
                $project
            );
        }
    }
}