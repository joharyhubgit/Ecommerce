<?php
class Produit {
    public static function produit_par_categorie($categorie_id) {
        $db = Flight::db();
        $stmt = $db->prepare('SELECT * FROM produit WHERE categorie_id = ?');
        $stmt->execute([$categorie_id]);
        return $stmt->fetchAll();
    }
}