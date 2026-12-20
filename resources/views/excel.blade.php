@extends('layout', ['title' => 'Excel'])

@section('content')
<h1>Excel</h1>
<p class="muted">Загрузите файл XLSX до 2 МБ. Импорт читает первый лист и добавляет новые записи.</p>
<div class="excel-grid">
    @foreach ([
    'clients' => ['Клиенты', 'name, phone', 'Для номера телефона задайте текстовый формат.'],
    'dishes' => ['Меню', 'name, price', 'Цену укажите числом с точностью до двух знаков.'],
    'orders' => ['Заказы', 'client_id, dish_ids', 'Укажите ID клиента и ID блюд через запятую. Например, 2,5.'],
    ] as $section => [$heading, $columns, $hint])
    <section class="card form-card">
        <h2>{{ $heading }}</h2>
        <p>Колонки <code>{{ $columns }}</code></p>
        <p class="muted">{{ $hint }}</p>
        <a href="{{ route('excel.export', $section) }}">Скачать XLSX</a>
        <form method="post" action="{{ route('excel.import', $section) }}" enctype="multipart/form-data">
            @csrf
            <label for="workbook-{{ $section }}">Файл XLSX</label>
            <input id="workbook-{{ $section }}" type="file" name="workbook" accept=".xlsx" required>
            <button class="button" type="submit">Импортировать</button>
        </form>
    </section>
    @endforeach
</div>
@endsection