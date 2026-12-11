@extends('layouts.app')

@section('title', 'Перегляд страви: ' . $dish->name)

@section('content')
    <h1>{{ $dish->name }}</h1>

    <ul>
        <li><strong>Категорія:</strong> {{ $dish->category }}</li>
        <li><strong>Ціна:</strong> {{ number_format($dish->price, 2, '.', ' ') }} грн</li>
        <li><strong>Опис:</strong> {{ $dish->description ?? 'Відсутній' }}</li>
    </ul>

    <h3>Склад (інгредієнти):</h3>
    <div style="margin-bottom: 16px;">
        @forelse ($dish->ingredients as $ingredient)
            <span style="display: inline-block; background: #e2e8f0; padding: 4px 10px; border-radius: 12px; margin-right: 6px; font-size: 13px;">
                {{ $ingredient->name }}
                @if ($ingredient->is_allergen)
                    <strong>(алерген)</strong>
                @endif
            </span>
        @empty
            <span>Інгредієнти не вказані.</span>
        @endforelse
    </div>

    <p>
        <a href="{{ route('dish.edit', $dish) }}">Редагувати</a> |
        <a href="{{ route('dish.index') }}">Назад до меню</a>
    </p>
@endsection
