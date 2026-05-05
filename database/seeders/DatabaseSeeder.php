<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
       
        
        // $users=['samiullah','samim','tariq','haroon','munsif','abdurahman','sayal','ahmad','Misba','shmas','maaz','mashal','zaryal'];
        // for($i =0; $i<10; $i++ ){
            
        //     User::factory()->create([
        //         'name' => $users[$i],
        //         'email' => $users[$i].'@example'.$i.'.com',
        //     ]);
        // }
        Category::class;
    }
}
