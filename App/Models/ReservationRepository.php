<?php

namespace App\Models;

use App\Core\Database;
use PDO;
use PDOException;

class ReservationRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function isBikeFree(int $bikeId, string $start, string $end): bool
    {
        $query = $this->pdo->prepare(
            "SELECT COUNT(*) FROM reservations
            WHERE bike_id = :bike
            AND status = 'accepted'
            AND start_date < :end
            AND end_date > :start"
        );
        $query->bindValue(':bike', $bikeId, PDO::PARAM_INT);
        $query->bindValue(':start', $start, PDO::PARAM_STR);
        $query->bindValue(':end', $end, PDO::PARAM_STR);
        $query->execute();

        return (int) $query->fetchColumn() === 0;
    }

    public function insert(Reservation $reservation): bool
    {
        $query = $this->pdo->prepare(
            "INSERT INTO reservations (res_num, user_id, bike_id, start_date, end_date, status)
            VALUES (:num, :user, :bike, :start, :end, 'pending')"
        );
        $query->bindValue(':num', $reservation->getResNum(), PDO::PARAM_INT);
        $query->bindValue(':user', $reservation->getUserId(), PDO::PARAM_INT);
        $query->bindValue(':bike', $reservation->getBikeId(), PDO::PARAM_INT);
        $query->bindValue(':start', $reservation->getStartDate(), PDO::PARAM_STR);
        $query->bindValue(':end', $reservation->getEndDate(), PDO::PARAM_STR);

        try {
            return $query->execute();
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                return false;
            }
            throw $e;
        }
    }

    public function findByNum(int $num, int $userId): ?Reservation
    {
        $query = $this->pdo->prepare(
            "SELECT * FROM reservations WHERE res_num = :num AND user_id = :user"
        );
        $query->bindValue(':num', $num, PDO::PARAM_INT);
        $query->bindValue(':user', $userId, PDO::PARAM_INT);
        $query->execute();

        $ligne = $query->fetch(PDO::FETCH_ASSOC);

        return $ligne ? hydrate(Reservation::class, $ligne) : null;
    }
}