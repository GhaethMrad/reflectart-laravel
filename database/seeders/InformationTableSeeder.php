<?php

namespace Database\Seeders;

use App\Models\Information;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InformationTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Information::create([
            'description_about' => 'Officia id eu irure nisi adipisicing aliquip et labore mollit tempor commodo anim.',
            'description_team' => 'Aliqua mollit non mollit laborum quis enim eu velit minim est voluptate eiusmod pariatur. Id ex magna duis consequat eiusmod ad ad et magna est. Fugiat Lorem labore velit dolor incididunt labore cupidatat exercitation. Dolore consequat deserunt duis mollit minim enim veniam exercitation culpa amet laborum. Nisi commodo voluptate in labore.',
            'description_service' => 'Voluptate excepteur magna adipisicing elit magna Lorem ea elit qui consequat culpa excepteur culpa. Voluptate ut ad esse magna adipisicing consequat excepteur tempor ut ex nostrud duis sunt laborum. Tempor fugiat esse sunt mollit cupidatat fugiat tempor cupidatat. Labore anim minim ullamco est eiusmod aliquip reprehenderit sunt proident. Nisi ex consectetur esse amet nulla nulla velit aliqua.',
            'description_addresse_1' =>     'Elit aliqua sunt nostrud aliqua.'  ,
            'description_addresse_2' =>     'Veniam eiusmod ex sint occaecat esse quis minim qui qui ad in in.'  ,
            'account_Fecbook_instgram' =>     'refelectart.a'  ,
            'email' =>     'refelectart@gmail.com'  ,
            'website_url' =>     'https://gitlab.com/'  ,
            'phone' =>     '+963 945 260 148'  ,
        ]);
    }
}
