<!doctype html>
<html lang="ru">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} · В ресторане</title>
    <link rel="stylesheet" href="{{ asset('restaurant.css') }}">
</head>

<body>
    <header class="topbar">
        <div class="shell topbar-inner">
            <a class="brand" href="{{ route('orders.index') }}">В ресторане</a>
            <nav aria-label="Основная навигация">
                @foreach (['orders' => 'Заказы', 'clients' => 'Клиенты', 'dishes' => 'Меню', 'excel' => 'Excel'] as $section => $label)
                <a href="{{ route($section . '.index') }}" @if(request()->routeIs($section . '.*')) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </nav>
        </div>
    </header>

    <main class="shell content">
        @if (session('status'))
        <div class="notice" role="status">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
        <div class="notice error" role="alert">
            <ul>
                @foreach ($errors->all() as $message)
                <li>{{ $message }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @yield('content')
    </main>
</body>

</html>