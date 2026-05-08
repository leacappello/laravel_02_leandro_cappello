<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Blog Tech</title>
</head>
<body>

    <h1>Blog Tech</h1>

    <nav>
        <a href="{{ route('home') }}">Homepage</a> |
        <a href="{{ route('about') }}">Chi siamo</a> |
        <a href="{{ route('services') }}">Servizi</a>
    </nav>

    <h2>Ultimi articoli</h2>

    @foreach ($articles as $article)
        <article>
            <h3>{{ $article['title'] }}</h3>
            <p>Categoria: {{ $article['category'] }}</p>
            <a href="{{ route('article.detail', ['id' => $article['id']]) }}">
                Leggi articolo
            </a>
        </article>

        <hr>
    @endforeach

</body>
</html>