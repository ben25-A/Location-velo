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

        public function searchPending(string $search = ''): array
    {
        $sql = "SELECT r.res_num, r.res_date, r.start_date, r.end_date, u.firstname, u.lastname, b.registration_number
                FROM reservations r
                JOIN users u ON u.user_id = r.user_id
                JOIN bikes b ON b.bike_id = r.bike_id
                WHERE r.status = 'pending'";

        $params = [];

        if ($search !== '') {
            $sql .= " AND (r.res_num LIKE :s1
                        OR u.firstname LIKE :s2
                        OR u.lastname LIKE :s3
                        OR CONCAT(u.firstname, ' ', u.lastname) LIKE :s4
                        OR b.registration_number LIKE :s5)";

            $like = '%' . addcslashes($search, '%_\\') . '%';

            foreach (['s1', 's2', 's3', 's4', 's5'] as $name) {
                $params[':' . $name] = $like;
            }
        }

        $sql .= " ORDER BY r.res_date ASC";

        $query = $this->pdo->prepare($sql);
        $query->execute($params);

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

        public function findPendingByNum(int $resNum): ?array
    {
        $query = $this->pdo->prepare(
            "SELECT res_num, bike_id, start_date, end_date
            FROM reservations
            WHERE res_num = :num AND status = 'pending'"
        );
        $query->bindValue(':num', $resNum, PDO::PARAM_INT);
        $query->execute();

        $ligne = $query->fetch(PDO::FETCH_ASSOC);

        return $ligne ?: null;
    }

    public function updateStatus(int $resNum, string $status): bool
    {
        if (!in_array($status, ['accepted', 'rejected'], true)) {
            return false;
        }

        $query = $this->pdo->prepare(
            "UPDATE reservations
            SET status = :status
            WHERE res_num = :num AND status = 'pending'"
        );
        $query->bindValue(':status', $status, PDO::PARAM_STR);
        $query->bindValue(':num', $resNum, PDO::PARAM_INT);
        $query->execute();

        return $query->rowCount() > 0;
    }

        public function delete(int $resNum): bool
    {
        $query = $this->pdo->prepare("DELETE FROM reservations WHERE res_num = :num");
        $query->bindValue(':num', $resNum, PDO::PARAM_INT);
        $query->execute();

        return $query->rowCount() > 0;
    }

    public function findAllWithDetails(): array
    {
        $query = $this->pdo->query(
            "SELECT r.res_num, r.res_date, r.start_date, r.end_date, r.status,
                    u.firstname, u.lastname, b.registration_number
            FROM reservations r
            JOIN users u ON u.user_id = r.user_id
            JOIN bikes b ON b.bike_id = r.bike_id
            ORDER BY r.start_date DESC"
        );

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }
}