<?php

Flight::route('GET /', function () {
    page('home', [], 'Accueil');
});

Flight::route('GET /categorie/@id:[0-9]+', function ($id) {
    $categorie = Categorie::par_id($id);
    $produits  = Produit::produit_par_categorie($id);
    page('produits', ['categorie' => $categorie, 'produits' => $produits], 'Produits par catégorie');
});