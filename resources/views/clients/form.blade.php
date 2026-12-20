@extends('layout', ['title' => 'Клиент'])

@section('content')
<a class="back" href="{{ route('clients.index') }}">← Клиенты</a>
<h1>{{ $client->exists ? 'Редактирование' : 'Добавление' }}</h1>

<form class="card form-card" method="post" action="{{ $client->exists ? route('clients.update', $client) : route('clients.store') }}">
    @csrf
    @if ($client->exists)
    @method('PUT')
    @endif
    <label for="name">Имя</label>
    <input id="name" name="name" type="text" value="{{ is_scalar($name = old('name', $client->name)) ? $name : '' }}" required maxlength="150">

    <label for="phone">Телефон (необязательно)</label>
    <input id="phone" name="phone" type="tel" value="{{ $client->phone }}" maxlength="40">

    <button class="button" type="submit">Сохранить</button>
</form>
@endsection
