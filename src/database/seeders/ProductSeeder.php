<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->truncate();

        for ($i = 0; $i < 50; $i++) {
            DB::table('products')->insert([
                'name' => 'Product '.($i + 1),
                'description' => 'Dolorem dolorum autem cupiditate autem est eaque et mollitia aut beatae et consequatur omnis reprehenderit eos repellat in velit eos sed consequatur.',
                'price' => fake()->randomFloat(2, 50, 3000),
                'rating' => fake()->randomFloat(1, 1, 5),
            ]);
        }
    }
}
