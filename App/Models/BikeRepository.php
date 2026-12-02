<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class BikeRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function findAvailable(): array
    {
        $query = $this->pdo->prepare("SELECT * FROM bikes WHERE availability = 1");
        $query->execute();

        $bikes = [];
        foreach ($query->fetchAll(PDO::FETCH_ASSOC) as $ligne) {
            $bikes[] = hydrate(Bike::class, $ligne);
        }

        return $bikes;
    }

    public function findById(int $id): ?Bike
    {
        $query = $this->pdo->prepare("SELECT * FROM bikes WHERE bike_id = :id");
        $query->bindValue(':id', $id, PDO::PARAM_INT);
        $query->execute();

        $ligne = $query->fetch(PDO::FETCH_ASSOC);

        return $ligne ? hydrate(Bike::class, $ligne) : null;
    }
}