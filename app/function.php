<?php
function page($vue, $donnees = [], string $titre = 'titre') {
     try {
        $cats = Categorie::all();
    } catch (Throwable $e) {
        $cats = [];
    }

    Flight::render('partials/header', ['categories' => $cats], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $titre]);
}