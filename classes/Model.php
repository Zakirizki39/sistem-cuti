<?php

/**
 * Class Model (abstract)
 * Class induk untuk semua entitas. Menyediakan koneksi dan operasi dasar
 * (getAll, getById, delete). Method create() dan update() wajib
 * diimplementasikan oleh class turunan (polymorphism).
 */
abstract class Model
{
    protected PDO $conn;
    protected string $table;

    public function __construct()
    {
        $this->conn = Database::getInstance()->getConnection();
    }

    public function getAll(): array
    {
        $stmt = $this->conn->query("SELECT * FROM {$this->table} ORDER BY id ASC");
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    abstract public function create(array $data): bool;

    abstract public function update(int $id, array $data): bool;
}
