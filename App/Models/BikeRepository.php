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

    public function findAll(): array
    {
        $query = $this->pdo->query("SELECT * FROM bikes ORDER BY bike_id DESC");

        $bikes = [];
        foreach ($query->fetchAll(PDO::FETCH_ASSOC) as $ligne) {
            $bikes[] = hydrate(Bike::class, $ligne);
        }

        return $bikes;
    }

    public function existsByRegistration(string $registrationNumber): bool
    {
        $query = $this->pdo->prepare(
            "SELECT COUNT(*) FROM bikes WHERE registration_number = :reg"
        );
        $query->bindValue(':reg', $registrationNumber, PDO::PARAM_STR);
        $query->execute();

        return (int) $query->fetchColumn() > 0;
    }

    public function insert(Bike $bike): bool
    {
        $query = $this->pdo->prepare(
            "INSERT INTO bikes (registration_number, availability, photo)
            VALUES (:reg, :availability, :photo)"
        );
        $query->bindValue(':reg', $bike->getRegistrationNumber(), PDO::PARAM_STR);
        $query->bindValue(':availability', $bike->getAvailability() ? 1 : 0, PDO::PARAM_INT);
        $query->bindValue(':photo', $bike->getPhoto());

        return $query->execute();
    }
}