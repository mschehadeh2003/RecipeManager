<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Recipe;

class RecipeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Recipe::create([
            'name' => 'Spaghetti Carbonara',
            'description' => 'Classic Italian pasta dish with creamy sauce',
            'ingredients' => '400g spaghetti
200g bacon or pancetta
4 eggs
100g Parmesan cheese
Salt and pepper to taste',
            'instructions' => '1. Cook spaghetti in salted boiling water
2. Cut bacon into small pieces and fry until crispy
3. Whisk eggs with grated Parmesan cheese
4. Drain pasta and mix with hot bacon and fat
5. Add egg mixture quickly, stirring constantly
6. Season with salt and pepper'
        ]);

        Recipe::create([
            'name' => 'Chocolate Chip Cookies',
            'description' => 'Delicious homemade chocolate chip cookies',
            'ingredients' => '225g butter (softened)
200g brown sugar
100g white sugar
2 eggs
2 tsp vanilla extract
280g all-purpose flour
1 tsp baking soda
1 tsp salt
340g chocolate chips',
            'instructions' => '1. Preheat oven to 375°F
2. Mix butter and sugars until creamy
3. Beat in eggs and vanilla
4. Mix flour, baking soda, and salt separately
5. Combine wet and dry ingredients
6. Fold in chocolate chips
7. Drop spoonfuls onto baking sheet
8. Bake for 9-11 minutes until golden brown'
        ]);

        Recipe::create([
            'name' => 'Margherita Pizza',
            'description' => 'Simple Italian pizza with fresh tomatoes and mozzarella',
            'ingredients' => 'Pizza dough
400ml tomato sauce
250g fresh mozzarella
Fresh basil leaves
Olive oil
Salt and pepper',
            'instructions' => '1. Preheat oven to 475°F
2. Roll out pizza dough to desired thickness
3. Spread tomato sauce over dough
4. Tear mozzarella and distribute over sauce
5. Drizzle with olive oil
6. Bake for 12-15 minutes
7. Top with fresh basil and serve'
        ]);
    }
}
