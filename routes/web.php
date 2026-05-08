<?php

use Illuminate\Support\Facades\Route;

$articles = [
    [
        'id' => 1,
        'title' => 'Perché WordPress è ancora così usato',
        'category' => 'Web',
        'content' => 'WordPress continua a essere una delle piattaforme più utilizzate per creare siti web, blog e portali aziendali.'
    ],
    [
        'id' => 2,
        'title' => 'Laravel: perché è utile impararlo',
        'category' => 'Backend',
        'content' => 'Laravel permette di creare applicazioni web ordinate, moderne e più facili da mantenere.'
    ],
    [
        'id' => 3,
        'title' => 'GitHub come portfolio per sviluppatori',
        'category' => 'Developer',
        'content' => 'GitHub non serve solo per salvare codice, ma anche per mostrare i propri progetti e le proprie competenze.'
    ],
];

Route::get('/', function () use ($articles) {
    return view('home', ['articles' => $articles]);
})->name('home');

Route::get('/chi-siamo', function () {
    return view('about');
})->name('about');

Route::get('/servizi', function () {
    return view('services');
})->name('services');

Route::get('/articolo/{id}', function ($id) use ($articles) {
    foreach ($articles as $article) {
        if ($article['id'] == $id) {
            return view('article-detail', ['article' => $article]);
        }
    }

    abort(404);
})->name('article.detail');