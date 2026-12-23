<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class FilmSeeder extends Seeder
{
    public function run(): void
    {
        $u = DB::table('certificates')->where('name', 'U')->value('id');
        $pg = DB::table('certificates')->where('name', 'PG')->value('id');
        $a12 = DB::table('certificates')->where('name', '12a')->value('id');
        $a15 = DB::table('certificates')->where('name', '15')->value('id');
        $a18 = DB::table('certificates')->where('name', '18')->value('id');

        DB::table('films')->insert([
            ['title' => "Winter's Bone",      'year' => 2010, 'duration' => 100, 'certificate_id' => $a15],
            ['title' => "Do The Right Thing", 'year' => 1989, 'duration' => 120, 'certificate_id' => $a15],
            ['title' => "The Incredibles",    'year' => 2004, 'duration' => 115, 'certificate_id' => $u],
            ['title' => "The Godfather",      'year' => 1972, 'duration' => 177, 'certificate_id' => $a18],
            ['title' => "Dangerous Minds",    'year' => 1995, 'duration' => 99,  'certificate_id' => $a12],
            ['title' => "Spirited Away",      'year' => 2001, 'duration' => 124, 'certificate_id' => $pg],
            ['title' => "Moonlight",          'year' => 2016, 'duration' => 111, 'certificate_id' => $a15],
            ['title' => "Life of PI",         'year' => 2012, 'duration' => 127, 'certificate_id' => $pg],
            ['title' => "Gravity",            'year' => 2013, 'duration' => 91,  'certificate_id' => $a12],
            ['title' => "Arrival",            'year' => 2016, 'duration' => 116, 'certificate_id' => $a12],
            ['title' => "Wonder Woman",       'year' => 2017, 'duration' => 141, 'certificate_id' => $a12],
            ['title' => "Mean Girls",         'year' => 2004, 'duration' => 97,  'certificate_id' => $a12],
            ['title' => "Inception",          'year' => 2010, 'duration' => 108, 'certificate_id' => $a12],
            ['title' => "Donnie Darko",       'year' => 2001, 'duration' => 113, 'certificate_id' => $a15],
            ['title' => "Get Out",            'year' => 2017, 'duration' => 117, 'certificate_id' => $a15],
        ]);
    }
}
