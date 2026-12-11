<?php

namespace App\Http\Controllers;

use App\Models\Dish;
use App\Http\Requests\DishRequest;
use Illuminate\Http\Request;
use App\Models\Ingredient;
use Illuminate\Support\Arr;
class DishController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'ingredient' => [
                'nullable',
                'integer',
                'exists:ingredients,id',
            ],
        ]);

        $ingredientId = $request->query('ingredient');

        $dishes = Dish::query()
            ->with(['translations', 'ingredients'])
            ->withCount('ingredients')
            ->when(
                $ingredientId,
                fn ($query) => $query->whereHas(
                    'ingredients',
                    fn ($q) => $q->whereKey($ingredientId)
                )
            )
            ->orderBy('category')
            ->paginate(5)
            ->withQueryString();

        $ingredients = Ingredient::orderBy('name')->pluck('name', 'id');

        return view('dish.index', compact(
            'dishes',
            'ingredients',
            'ingredientId'
        ));
    }

    public function create()
    {
        return view('dish.create', [
            'ingredients' => Ingredient::orderBy('name')->pluck('name', 'id'),
            'selectedIngredients' => [],
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'category' => ['required', 'string', 'max:100'],
            'image' => ['nullable', 'string', 'max:255'],
            'ingredients' => ['sometimes', 'array'],
            'ingredients.*' => ['integer', 'distinct', 'exists:ingredients,id'],
        ]);

        $dish = Dish::create(Arr::except($data, ['ingredients']));
        $dish->ingredients()->sync($data['ingredients'] ?? []);

        return redirect()->route('dish.show', $dish)->with('success', 'Страву створено.');
    }

    public function show(Dish $dish)
    {
        $dish->load(['translations', 'ingredients']);

        return view('dish.show', compact('dish'));
    }

    public function edit(Dish $dish)
    {
        $dish->load('ingredients');

        return view('dish.edit', [
            'dish' => $dish,
            'ingredients' => Ingredient::orderBy('name')->pluck('name', 'id'),
            'selectedIngredients' => $dish->ingredients->pluck('id')->all(),
        ]);
    }

    public function update(Request $request, Dish $dish)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'category' => ['required', 'string', 'max:100'],
            'image' => ['nullable', 'string', 'max:255'],
            'ingredients' => ['sometimes', 'array'],
            'ingredients.*' => ['integer', 'distinct', 'exists:ingredients,id'],
        ]);

        $dish->update(Arr::except($data, ['ingredients']));
        $dish->ingredients()->sync($data['ingredients'] ?? []);

        return redirect()->route('dish.show', $dish)->with('success', 'Страву оновлено.');
    }

    public function destroy(Dish $dish)
    {
        $dish->delete();

        return redirect()->route('dish.index')
            ->with('success', 'Страву видалено з меню!');
    }
}
