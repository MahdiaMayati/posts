<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\Hash;
use  App\Models\User;
use  App\Models\Post;
use  App\Models\Comment;
namespace Database\Factories;


use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserPostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {  
          User::factory(10)->create();
          Post::factory(50)->create();
          Comment::factory(200)->create(); 
        //      $this->call([
        // UserPostSeeder::class,
        
        // PostSeeder::class,
        // CommentSeeder::class,
    // ]);
    //   $this->call([
    //     UserSeeder::class,
    //     PostSeeder::class,
    //     CommentSeeder::class,
    // ]);
            }
}
