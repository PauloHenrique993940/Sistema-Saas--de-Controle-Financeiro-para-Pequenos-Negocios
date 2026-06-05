<?php

namespace App\Core;

abstract class Model
{
    protected Database $db;
    protected string $table = '';
    protected string $primaryKey = 'id';
    protected array $fillable = [];

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findAll(array $conditions = [], string $orderBy = '', int $limit = 0, int $offset = 0): array
    {
        $sql    = "SELECT * FROM {$this->table}";
        $params = [];

        if (!empty($conditions)) {
            $clauses = [];
            foreach ($conditions as $col => $val) {
                $clauses[] = "{$col} = ?";
                $params[]  = $val;
            }
            $sql .= ' WHERE ' . implode(' AND ', $clauses);
        }

        if ($orderBy) {
            $sql .= " ORDER BY {$orderBy}";
        }

        if ($limit > 0) {
            $sql .= " LIMIT {$limit}";
            if ($offset > 0) {
                $sql .= " OFFSET {$offset}";
            }
        }

        return $this->db->fetchAll($sql, $params);
    }

    public function findById(int $id): array|false
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ?";
        return $this->db->fetchOne($sql, [$id]);
    }

    public function findOne(array $conditions): array|false
    {
        $clauses = [];
        $params  = [];

        foreach ($conditions as $col => $val) {
            $clauses[] = "{$col} = ?";
            $params[]  = $val;
        }

        $sql = "SELECT * FROM {$this->table} WHERE " . implode(' AND ', $clauses) . ' LIMIT 1';
        return $this->db->fetchOne($sql, $params);
    }

    public function create(array $data): string
    {
        $data    = $this->filterFillable($data);
        $cols    = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $sql     = "INSERT INTO {$this->table} ({$cols}) VALUES ({$placeholders})";
        return $this->db->insert($sql, array_values($data));
    }

    public function update(int $id, array $data): int
    {
        $data    = $this->filterFillable($data);
        $clauses = [];
        foreach (array_keys($data) as $col) {
            $clauses[] = "{$col} = ?";
        }
        $sql    = "UPDATE {$this->table} SET " . implode(', ', $clauses) . " WHERE {$this->primaryKey} = ?";
        $params = array_values($data);
        $params[] = $id;
        return $this->db->execute($sql, $params);
    }

    public function delete(int $id): int
    {
        $sql = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = ?";
        return $this->db->execute($sql, [$id]);
    }

    public function count(array $conditions = []): int
    {
        $sql    = "SELECT COUNT(*) as total FROM {$this->table}";
        $params = [];

        if (!empty($conditions)) {
            $clauses = [];
            foreach ($conditions as $col => $val) {
                $clauses[] = "{$col} = ?";
                $params[]  = $val;
            }
            $sql .= ' WHERE ' . implode(' AND ', $clauses);
        }

        $row = $this->db->fetchOne($sql, $params);
        return (int) ($row['total'] ?? 0);
    }

    private function filterFillable(array $data): array
    {
        if (empty($this->fillable)) {
            return $data;
        }
        return array_intersect_key($data, array_flip($this->fillable));
    }

    public function rawQuery(string $sql, array $params = []): array
    {
        return $this->db->fetchAll($sql, $params);
    }

    public function rawQueryOne(string $sql, array $params = []): array|false
    {
        return $this->db->fetchOne($sql, $params);
    }

    public function rawExecute(string $sql, array $params = []): int
    {
        return $this->db->execute($sql, $params);
    }
}
