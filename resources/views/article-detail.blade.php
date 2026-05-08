<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>{{ $article['title'] }}</title>
</head>
<body>

    <nav>
        <a href="{{ route('home') }}">Homepage</a> |
        <a href="{{ route('about') }}">Chi siamo</a> |
        <a href="{{ route('services') }}">Servizi</a>
    </nav>

    <h1>{{ $article['title'] }}</h1>

    <p><strong>Categoria:</strong> {{ $article['category'] }}</p>

    <p>{{ $article['content'] }}</p>

    <a href="{{ route('home') }}">Torna alla homepage</a>

</body>
</html>