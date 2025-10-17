<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Database\Seeder;

use function PHPSTORM_META\elementType;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(UserTableSeeder::class);
        $this->call(InformationTableSeeder::class);
        $this->call(ServicesTableSeeder::class);

        
     
    }

    
}
