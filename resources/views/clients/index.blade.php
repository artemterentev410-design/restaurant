@extends('layout', ['title' => 'Клиенты'])

@section('content')
<header class="page-heading">
    <div>
        <h1>Клиенты</h1>
        <p>Записей в разделе: {{ $clients->total() }}</p>
    </div>
    <a class="button" href="{{ route('clients.create') }}">+ Клиент</a>
</header>

<section class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Имя</th>
                    <th>Телефон</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($clients as $client)
                <tr>
                    <td class="muted">#{{ $client->id }}</td>
                    <td>{{ $client->name }}</td>
                    <td>{{ $client->phone ?? '—' }}</td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('clients.edit', $client) }}">Изменить</a>
                            <form method="post" action="{{ route('clients.destroy', $client) }}" onsubmit="return confirm('Удалить запись?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-button danger" type="submit">Удалить</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td class="empty" colspan="4">В этом разделе пока нет записей.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $clients->links('pagination') }}
</section>
@endsection