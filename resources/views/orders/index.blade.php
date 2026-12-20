@extends('layout', ['title' => 'Заказы'])

@section('content')
<header class="page-heading">
    <div><h1>Заказы</h1><p>Записей в разделе: {{ $orders->count() }}</p></div>
    <a class="button" href="{{ route('orders.create') }}">+ Заказ</a>
</header>

<section class="card">
    <div class="table-wrap">
        <table>
            <thead><tr><th>ID</th><th>Клиент</th><th>Блюда</th><th>Действия</th></tr></thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td class="muted">#{{ $order->id }}</td>
                        <td>{{ $order->client->name }}</td>
                        <td>{{ $order->dishes->pluck('name')->implode(', ') }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('orders.edit', $order) }}">Изменить</a>
                                <form method="post" action="{{ route('orders.destroy', $order) }}" onsubmit="return confirm('Удалить запись?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-button danger" type="submit">Удалить</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td class="empty" colspan="4">В этом разделе пока нет записей.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $orders->links('pagination') }}
</section>
@endsection

