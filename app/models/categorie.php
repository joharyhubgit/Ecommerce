<?php
Class Categorie {
    public static function all() {
        $db = Flight::db();
        $stmt = $db->query('SELECT * FROM categories');
        return $stmt->fetchAll();
    }
}