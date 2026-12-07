<?php

namespace App\Models;

use App\Services\Database;

class User
{
    private int $id;
    private string $email;
    private string $passwordHash;
    private string $role;
    private ?int $equipeId;

    public function __construct(
        int $id,
        string $email,
        string $passwordHash,
        string $role,
        ?int $equipeId
    ) {
        $this->id = $id;
        $this->email = $email;
        $this->passwordHash = $passwordHash;
        $this->role = $role;
        $this->equipeId = $equipeId;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPasswordHash(): string
    {
        return $this->passwordHash;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function getEquipeId(): ?int
    {
        return $this->equipeId;
    }

    public static function findById(int $id): ?self
    {
        $pdo = Database::getConnection();
        $statement = $pdo->prepare(
            'SELECT id, email, password_hash, role, equipe_id
             FROM users
             WHERE id = :id'
        );
        $statement->execute(['id' => $id]);
        $row = $statement->fetch();

        if ($row === false) {
            return null;
        }

        return new self(
            (int) $row['id'],
            $row['email'],
            $row['password_hash'],
            $row['role'],
            $row['equipe_id'] !== null ? (int) $row['equipe_id'] : null
        );
    }

    public static function findByEmail(string $email): ?self
    {
        $pdo = Database::getConnection();
        $statement = $pdo->prepare(
            'SELECT id, email, password_hash, role, equipe_id
             FROM users
             WHERE email = :email'
        );
        $statement->execute(['email' => $email]);
        $row = $statement->fetch();

        if ($row === false) {
            return null;
        }

        return new self(
            (int) $row['id'],
            $row['email'],
            $row['password_hash'],
            $row['role'],
            $row['equipe_id'] !== null ? (int) $row['equipe_id'] : null
        );
    }
}
