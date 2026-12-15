<?php
class Categorie
{
    public static function all()
    {
        $db = Flight::db();
        $stmt = $db->query('SELECT * FROM categorie');
        return $stmt->fetchAll();
    }

    public static function par_id($id)
    {
        $db = Flight::db();
        $stmt = $db->prepare('SELECT * FROM categorie WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}
