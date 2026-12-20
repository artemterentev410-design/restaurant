@extends('layout', ['title' => 'Блюдо'])

@section('content')
<a class="back" href="{{ route('dishes.index') }}">← Меню</a>
<h1>{{ $dish->exists ? 'Редактирование' : 'Добавление' }}</h1>

<form class="card form-card" method="post" action="{{ $dish->exists ? route('dishes.update', $dish) : route('dishes.store') }}">
    @csrf
    @if ($dish->exists)
    @method('PUT')
    @endif
    <label for="name">Название</label>
    <input id="name" name="name" type="text" value="{{ is_scalar($name = old('name', $dish->name)) ? $name : '' }}" required maxlength="150">

    <label for="price">Цена</label>
    <input id="price" name="price" type="number" value="{{ is_scalar($price = old('price', $dish->price)) ? $price : '' }}" required step="0.01" min="0.01" max="99999999.99">

    <button class="button" type="submit">Сохранить</button>
</form>
@endsection