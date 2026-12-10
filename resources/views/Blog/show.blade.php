@extends('layouts.app')

@section('title', $blog->title)

@section('content')
    <article>
        <h1>{{ $blog->title }}</h1>

        <p class="meta">
            Категорія: {{ $blog->category?->category_name ?? 'Без категорії' }}
            · Дата: {{ $blog->dt_created?->format('d.m.Y H:i') }}
            · Автор: {{ $blog->author?->name ?? 'Редакція' }}
        </p>

        @if ($blog->description)
            <p><strong>{{ $blog->description }}</strong></p>
        @endif

        <div>
            {!! nl2br(e($blog->text)) !!}
        </div>

        <div class="tags" style="margin: 12px 0;">
            @forelse ($blog->filters as $filter)
                <span class="tag" style="display: inline-block; background: #e2e8f0; padding: 4px 10px; border-radius: 12px; margin-right: 6px; font-size: 13px;">
                    {{ $filter->filter_name }}
                </span>
            @empty
                <span>Міток немає.</span>
            @endforelse
        </div>
    </article>
    <p>
        <a href="{{ route('blog.edit', $blog) }}">Редагувати</a> |
        <a href="{{ route('blog.tags', $blog) }}">Редагувати мітки</a> |
        <a href="{{ route('blog.index') }}">До списку записів</a>
    </p>

    <form method="POST" action="{{ route('blog.destroy', $blog) }}">
        @csrf
        @method('DELETE')
        <button type="submit" onclick="return confirm('Видалити запис?')">Видалити</button>
    </form>
@endsection
