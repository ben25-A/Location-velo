<?php

namespace App\Models;

use App\Core\Database;
use PDO;
use PDOException;

class User
{
    public function findByLogin(string $login): ?array
    {
        $pdo = Database::getInstance()->getConnection();

        $stmt = $pdo->prepare(
            'SELECT user_id, firstname, lastname, login, password, role
            FROM users
            WHERE login = :login
            LIMIT 1'
        );
        
        $stmt->execute(['login' => $login]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }

    public function createClient(string $firstname, string $lastname, string $login, string $passwordHash): bool
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare(
            "INSERT INTO users (firstname, lastname, login, password, role)
            VALUES (:firstname, :lastname, :login, :password, 'client')"
        );

        try {
            $stmt->execute([
                'firstname' => $firstname,
                'lastname'  => $lastname,
                'login'     => $login,
                'password'  => $passwordHash,
            ]);
        } catch (PDOException $exception) {
            $errorInfo = $exception->errorInfo;
            if ($exception->getCode() === '23000' && (int) ($errorInfo[1] ?? 0) === 1062) {
                return false;
            }

            throw $exception;
        }

        return true;
    }

    public function updatePasswordHash(int $userId, string $passwordHash): void
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare(
            'UPDATE users
            SET password = :password
            WHERE user_id = :user_id'
        );

        $stmt->execute([
            'password' => $passwordHash,
            'user_id'  => $userId,
        ]);
    }
}
