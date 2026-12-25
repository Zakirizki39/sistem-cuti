<?php

class Departemen extends Model
{
    protected string $table = 'departemen';

    public function create(array $data): bool
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO departemen (nama_departemen) VALUES (:nama)"
        );
        return $stmt->execute([':nama' => trim($data['nama_departemen'])]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->conn->prepare(
            "UPDATE departemen SET nama_departemen = :nama WHERE id = :id"
        );
        return $stmt->execute([':nama' => trim($data['nama_departemen']), ':id' => $id]);
    }
}
