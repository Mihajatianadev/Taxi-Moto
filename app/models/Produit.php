<?php
namespace app\models;
use PDO;

use PDOException;

class Produit
{
    private $database;

    public function __construct($database)
    {
        $this->setDatabase($database);
    }

    public function setDatabase($database)
    {
        $this->database = $database;
    }

    public function getDatabase()
    {
        return $this->database;
    }

    public function getProduits()
    {
        $DBH = $this->getDatabase();

        $query = "SELECT *
                FROM produit";

        $STH = null;

        try {
            $STH = $DBH->prepare($query);
            $STH->execute();

            return $STH->fetchAll();
        } catch (PDOException $e) {
            error_log($e->getMessage());
        }

        return null;
    }

    public function getProduit($id)
    {
        $allProduits = $this->getProduits();
        $produit = $allProduits[$id - 1];

        if ($produit != null) {
            return $produit;
        } else {
            return null;
        }
    }
}