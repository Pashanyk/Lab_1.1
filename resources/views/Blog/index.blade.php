@extends('layouts.app')
@section('title', 'Блог')
@section('content')
    <h1>Блог</h1>
    <div class="blog-grid">
        @forelse ($blogs as $blog)
            @include('blog._item', ['blog' => $blog])
        @empty
            <p>Записів поки немає.</p>
        @endforelse
    </div>
    {{ $blogs->links() }}
    <nav class="blog-filters" style="margin-bottom: 20px; display: flex; flex-wrap: wrap; gap: 8px;">
        <a
            href="{{ route('blog.index') }}"
            style="padding: 6px 12px; border-radius: 16px; text-decoration: none; {{ empty($filterId) ? 'background: #d35400; color: #fff;' : 'background: #e2e8f0; color: #333;' }}"
        >
            Усі записи
        </a>

        @foreach ($filters as $id => $name)
            <a
                href="{{ route('blog.index', ['filter' => $id]) }}"
                style="padding: 6px 12px; border-radius: 16px; text-decoration: none; {{ (int) $filterId === (int) $id ? 'background: #d35400; color: #fff;' : 'background: #e2e8f0; color: #333;' }}"
            >
                {{ $name }}
            </a>
        @endforeach
    </nav>
@endsection
