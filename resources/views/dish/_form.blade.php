@csrf
<div>
    <label for="name">Назва страви:</label><br>
    <input type="text" id="name" name="name" value="{{ old('name', $dish->name ?? '') }}" maxlength="100" required>
    @error('name')
    <div style="color: red;">{{ $message }}</div>
    @enderror
</div>

<div>
    <label for="category">Категорія:</label><br>
    <select id="category" name="category" required>
        <option value="">-- Оберіть категорію --</option>
        @foreach(\App\Enums\DishCategoryEnum::cases() as $cat)
            <option
                value="{{ $cat->value }}" {{ old('category', $dish->category ?? '') == $cat->value ? 'selected' : '' }}>
                {{ $cat->value }}
            </option>
        @endforeach
    </select>
    @error('category')
    <div style="color: red;">{{ $message }}</div>
    @enderror
</div>

<div>
    <label for="price">Ціна (грн):</label><br>
    <input type="number" step="0.01" id="price" name="price" value="{{ old('price', $dish->price ?? '') }}" min="0"
           required>
    @error('price')
    <div style="color: red;">{{ $message }}</div>
    @enderror
</div>

<div>
    <label for="description">Опис:</label><br>
    <textarea id="description" name="description">{{ old('description', $dish->description ?? '') }}</textarea>
    @error('description')
    <div style="color: red;">{{ $message }}</div>
    @enderror
</div>

<br>
<div style="margin-bottom: 16px;">
    <label for="ingredients">Інгредієнти</label><br>
    <select id="ingredients" name="ingredients[]" multiple>
        @foreach ($ingredients as $id => $name)
            <option
                value="{{ $id }}"
                @selected(in_array($id, old('ingredients', $selectedIngredients ?? [])))
            >
                {{ $name }}
            </option>
        @endforeach
    </select>
    @error('ingredients')
    <p style="color: red;">{{ $message }}</p>
    @enderror
</div>
<button type="submit">Зберегти страву</button>
