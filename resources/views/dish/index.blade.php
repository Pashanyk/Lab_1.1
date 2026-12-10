@extends('layouts.app')

@section('title', 'Меню ресторану')

@section('content')
    <style>
        .menu-box { max-width: 1140px; margin: 0 auto; font-family: sans-serif; color: #2d3436; }
        .menu-top { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 18px; }
        .pill { display: inline-block; padding: 5px 12px; border-radius: 16px; text-decoration: none; font-size: 13px; background: #eee; color: #333; margin: 3px; }
        .pill.active { background: #d35400; color: #fff; font-weight: bold; }
        .btn-add { background: #d35400; color: #fff; padding: 8px 14px; border-radius: 8px; text-decoration: none; font-weight: bold; }
        .ing-drop { position: relative; display: inline-block; margin-bottom: 16px; }
        .ing-drop summary { list-style: none; cursor: pointer; background: #f1f2f6; padding: 7px 14px; border-radius: 8px; font-weight: bold; font-size: 14px; border: 1px solid #dfe6e9; user-select: none; }
        .ing-drop summary::-webkit-details-marker { display: none; }
        .ing-panel { position: absolute; top: 115%; left: 0; z-index: 20; background: #fff; border: 1px solid #dfe6e9; border-radius: 12px; padding: 12px; width: 360px; max-width: 90vw; box-shadow: 0 8px 20px rgba(0,0,0,0.12); }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; margin-top: 20px; }
        .card { border: 1px solid #e0e0e0; border-radius: 12px; overflow: hidden; background: #fff; display: flex; flex-direction: column; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .card img { width: 100%; height: 180px; object-fit: cover; }
        .card-body { padding: 15px; flex: 1; display: flex; flex-direction: column; }
        .card-head { display: flex; justify-content: space-between; align-items: center; gap: 8px; margin-bottom: 8px; }
        .price { background: #fff3e0; color: #d35400; font-weight: bold; padding: 4px 8px; border-radius: 6px; white-space: nowrap; }
        .tag { display: inline-block; background: #f1f2f6; padding: 2px 7px; border-radius: 6px; font-size: 12px; margin: 2px 2px 0 0; }
        .tag.allergen { background: #ffeaa7; }
        .card-foot { display: flex; justify-content: space-between; padding: 10px 15px; background: #fafafa; border-top: 1px solid #eee; font-size: 13px; }
    </style>

    <div class="menu-box">
        <div class="menu-top">
            <h1 style="margin: 0;">Меню ресторану</h1>
            <div>
                <a href="{{ request()->fullUrlWithQuery(['lang' => 'uk']) }}" class="pill {{ app()->getLocale() === 'uk' ? 'active' : '' }}">UK</a>
                <a href="{{ request()->fullUrlWithQuery(['lang' => 'en']) }}" class="pill {{ app()->getLocale() === 'en' ? 'active' : '' }}">EN</a>
                <a href="{{ route('dish.create') }}" class="btn-add" style="margin-left: 8px;">+ Додати страву</a>
            </div>
        </div>

        @if(session('success'))
            <p style="color: green; font-weight: bold;">{{ session('success') }}</p>
        @endif

        <details class="ing-drop">
            <summary>
                Фільтр за інгредієнтом:
                <span style="color: #d35400;">{{ $ingredients[$ingredientId] ?? 'Усі' }}</span> ▾
            </summary>

            <div class="ing-panel">
                <a href="{{ route('dish.index', request()->except(['ingredient', 'page'])) }}" class="pill {{ empty($ingredientId) ? 'active' : '' }}">Усі</a>
                @foreach ($ingredients as $id => $name)
                    <a href="{{ route('dish.index', array_merge(request()->except('page'), ['ingredient' => $id])) }}" class="pill {{ (int) $ingredientId === (int) $id ? 'active' : '' }}">{{ $name }}</a>
                @endforeach
            </div>
        </details>

        <div class="grid">
            @forelse ($dishes as $dish)
                <article class="card">
                    <img src="{{ asset($dish->image ?? 'images/blog-placeholder.jpg') }}" alt="{{ $dish->localized_name }}">

                    <div class="card-body">
                        <small style="color: #888;">{{ $dish->localized_category ?? $dish->category }}</small>
                        <div class="card-head">
                            <h3 style="margin: 2px 0;"><a href="{{ route('dish.show', $dish) }}" style="color: #222; text-decoration: none;">{{ $dish->localized_name }}</a></h3>
                            <span class="price">{{ number_format($dish->price, 0, '.', ' ') }} грн</span>
                        </div>

                        <p style="color: #555; font-size: 14px; margin: 0 0 12px;">{{ $dish->localized_description }}</p>

                        <div style="margin-top: auto; border-top: 1px dashed #eee; padding-top: 8px; font-size: 12px;">
                            <strong>Склад ({{ $dish->ingredients_count }}):</strong><br>
                            @forelse ($dish->ingredients as $ing)
                                <span class="tag {{ $ing->is_allergen ? 'allergen' : '' }}">{{ $ing->name }}</span>
                            @empty
                                <span style="color: #999;">не вказано</span>
                            @endforelse
                        </div>
                    </div>

                    <div class="card-foot">
                        <a href="{{ route('dish.edit', $dish) }}" style="color: #0984e3; text-decoration: none;">Редагувати</a>
                        <form action="{{ route('dish.destroy', $dish) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Видалити страву?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background: none; border: none; color: #d63031; cursor: pointer; padding: 0;">Видалити</button>
                        </form>
                    </div>
                </article>
            @empty
                <p>Страв не знайдено.</p>
            @endforelse
        </div>

        <div style="margin-top: 20px;">
            {{ $dishes->links() }}
        </div>
    </div>
@endsection
