<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Repository
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public function query(string $sql, array $params = []): array
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function one(string $sql, array $params = []): ?array
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function execute(string $sql, array $params = []): bool
    {
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    public function insert(string $table, array $data): int
    {
        $columns = array_keys($data);
        $placeholders = array_map(fn ($column) => ':' . $column, $columns);
        $sql = 'INSERT INTO ' . $table . ' (' . implode(',', $columns) . ') VALUES (' . implode(',', $placeholders) . ')';
        $this->execute($sql, $data);
        return (int) $this->db->lastInsertId();
    }

    public function update(string $table, array $data, string $where, array $whereParams): bool
    {
        $sets = array_map(fn ($column) => $column . ' = :' . $column, array_keys($data));
        return $this->execute('UPDATE ' . $table . ' SET ' . implode(',', $sets) . ' WHERE ' . $where, array_merge($data, $whereParams));
    }
}
