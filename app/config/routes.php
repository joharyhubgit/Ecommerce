<?php

Flight::route('GET /', function () {
    try {
        $cats = Categorie::all();
    } catch (Throwable $e) {
        $cats = [];
    }

    Flight::render('partials/header', ['categories' => $cats], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render('home', [], 'contenu');
    Flight::render('layout', ['titre' => 'Accueil']);
});