<?php

namespace App\Queries;

use App\Models\Dish;
use Illuminate\Database\Eloquent\Builder;

class DishFilter
{
    private const SORTABLE = [
        'name' => 'dishes.name',
        'price' => 'dishes.price',
        'ingredients_count' => 'ingredients_count',
    ];

    public function apply(array $input): Builder
    {
        $query = Dish::query()
            ->with(['translations', 'ingredients'])
            ->withCount('ingredients');

        $query->when(
            $input['search'] ?? null,
            function (Builder $q, string $value) {
                $q->where(function (Builder $sub) use ($value) {
                    $sub->where('dishes.name', 'like', "%{$value}%")
                        ->orWhere('dishes.category', 'like', "%{$value}%")
                        ->orWhereHas(
                            'translations',
                            fn (Builder $t) => $t->where('name', 'like', "%{$value}%")
                        );
                });
            }
        );

        $query->when(
            $input['ingredient_name'] ?? null,
            fn (Builder $q, string $value) =>
            $q->whereHas(
                'ingredients',
                fn (Builder $related) =>
                $related->where('ingredients.name', 'like', "%{$value}%")
            )
        );

        $query->when(
            $input['ingredient'] ?? null,
            fn (Builder $q, $value) =>
            $q->whereHas(
                'ingredients',
                fn (Builder $related) =>
                $related->whereKey($value)
            )
        );

        return $this->sort($query, $input['sort'] ?? null);
    }

    private function sort(Builder $query, ?string $sort): Builder
    {
        $desc = str_starts_with($sort ?? '', '-');
        $field = $desc ? substr($sort, 1) : $sort;

        if (!isset(self::SORTABLE[$field])) {
            return $query->orderBy('dishes.category')
                ->orderBy('dishes.id');
        }

        return $query
            ->orderBy(self::SORTABLE[$field], $desc ? 'desc' : 'asc')
            ->orderBy('dishes.id');
    }
}
