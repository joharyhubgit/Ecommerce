<?php
Class Categorie {
    public static function all() {
        $db = Flight::db();
        $stmt = $db->query('SELECT * FROM categorie'); 
        return $stmt->fetchAll();
    }
}