@extends('layout', ['title' => 'Заказ'])

@section('content')
<a class="back" href="{{ route('orders.index') }}">← Заказы</a>
<h1>{{ $order->exists ? 'Редактирование' : 'Добавление' }}</h1>

<form class="card form-card" method="post" action="{{ $order->exists ? route('orders.update', $order) : route('orders.store') }}">
    @csrf
    @if ($order->exists)
        @method('PUT')
    @endif
    @if ($clients->isEmpty() || $dishes->isEmpty())
        <p>Для заказа добавьте <a href="{{ route('clients.create') }}">клиента</a> и <a href="{{ route('dishes.create') }}">блюдо</a>.</p>
    @endif

    @php
        $selectedClient = old('client_id', $order->client_id);
        $selectedDishes = session()->hasOldInput('_token') ? (array) old('dish_ids', []) : $selectedDishes;
    @endphp

    <label for="client_id">Клиент</label>
    <select id="client_id" name="client_id" required>
        <option value="">Выберите клиента</option>
        @foreach ($clients as $client)
            <option value="{{ $client->id }}" @selected(is_scalar($selectedClient) && (string) $selectedClient === (string) $client->id)>
                {{ $client->name }}{{ $client->phone ? ' · ' . $client->phone : '' }}
            </option>
        @endforeach
    </select>

    <fieldset>
        <legend>Блюда</legend>
        <p class="muted">Выберите хотя бы одно блюдо.</p>
        @foreach ($dishes as $dish)
            <label class="check">
                <input type="checkbox" name="dish_ids[]" value="{{ $dish->id }}" @checked(in_array($dish->id, $selectedDishes))>
                {{ $dish->name }} · {{ $dish->price }} ₽
            </label>
        @endforeach
    </fieldset>

    <button class="button" type="submit" @disabled($clients->isEmpty() || $dishes->isEmpty())>Сохранить</button>
</form>
@endsection

