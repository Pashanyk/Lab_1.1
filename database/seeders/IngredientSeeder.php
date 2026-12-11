<?php

namespace Database\Seeders;

use App\Models\Dish;
use App\Models\Ingredient;
use Illuminate\Database\Seeder;

class IngredientSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Куряче філе', 'is_allergen' => false],
            ['name' => 'Салат Айсберг', 'is_allergen' => false],
            ['name' => 'Сир Пармезан', 'is_allergen' => true],
            ['name' => 'Соус Цезар', 'is_allergen' => true],
            ['name' => 'Картопля', 'is_allergen' => false],
            ['name' => 'Сметана', 'is_allergen' => true],
            ['name' => 'Буряк', 'is_allergen' => false],
            ['name' => 'Сир Фета', 'is_allergen' => true],
            ['name' => 'Вершки', 'is_allergen' => true],
            ['name' => 'Борошно пшеничне', 'is_allergen' => true],
            ['name' => 'Ягоди та фрукти', 'is_allergen' => false],
            ['name' => 'Свіжі овочі', 'is_allergen' => false],
            ['name' => 'Оливкова олія', 'is_allergen' => false],
        ];

        foreach ($items as $item) {
            Ingredient::firstOrCreate(['name' => $item['name']], $item);
        }
        $dishIngredients = [
            'Цезар' => ['Салат Айсберг', 'Куряче філе', 'Соус Цезар', 'Сир Пармезан'],
            'Куряча відбивна' => ['Куряче філе', 'Борошно пшеничне'],
            'Кампот' => ['Ягоди та фрукти'],
            'Морозвиво' => ['Вершки'],
            'Борщ український' => ['Буряк', 'Картопля', 'Сметана'],
            'Вареники з картоплею' => ['Картопля', 'Борошно пшеничне', 'Сметана'],
            'Грецький салат' => ['Свіжі овочі', 'Сир Фета', 'Оливкова олія'],
            'Чізкейк Нью-Йорк' => ['Вершки', 'Борошно пшеничне'],
        ];

        foreach ($dishIngredients as $dishName => $ingredientNames) {
            $dish = Dish::where('name', $dishName)->first();
            if ($dish) {
                $ids = Ingredient::whereIn('name', $ingredientNames)->pluck('id')->all();
                $dish->ingredients()->sync($ids);
            }
        }
    }
}
