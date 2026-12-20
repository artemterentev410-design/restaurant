@extends('layout', ['title' => 'Меню'])

@section('content')
<header class="page-heading">
    <div>
        <h1>Меню</h1>
        <p>Записей в разделе: {{ $dishes->total() }}</p>
    </div>
    <a class="button" href="{{ route('dishes.create') }}">+ Блюдо</a>
</header>

<section class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Название</th>
                    <th>Цена</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($dishes as $dish)
                <tr>
                    <td class="muted">#{{ $dish->id }}</td>
                    <td>{{ $dish->name }}</td>
                    <td>{{ $dish->price . ' ₽' }}</td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('dishes.edit', $dish) }}">Изменить</a>
                            <form method="post" action="{{ route('dishes.destroy', $dish) }}" onsubmit="return confirm('Удалить запись?')">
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
    {{ $dishes->links('pagination') }}
</section>
@endsection