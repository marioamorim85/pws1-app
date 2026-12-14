<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', config('app.name'))</title>
    <link href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('estilos')
</head>
<body>
    @include('partials.menu')

    

    <main class="contentor">
        @if (session('sucesso'))
            <x-alerta tipo="sucesso">
                {{ session('sucesso') }}
            </x-alerta>
        @endif
        @yield('conteudo')
    </main>

    @include('partials.rodape')
</body>
</html>