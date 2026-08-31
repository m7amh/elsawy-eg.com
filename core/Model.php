<?php
/**
 * ==========================================================
 * Model — Base Model with CRUD
 * ==========================================================
 */

class Model
{
    protected string $table = '';
    protected string $primaryKey = 'id';
    protected array $fillable = [];
    protected bool $timestamps = true;
    protected bool $softDelete = false;

    /**
     * Find a record by ID
     */
    public function find(int $id): array|false
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = :id";
        if ($this->softDelete) {
            $sql .= " AND deleted_at IS NULL";
        }
        $sql .= " LIMIT 1";
        return Database::fetch($sql, ['id' => $id]);
    }

    /**
     * Find by slug
     */
    public function findBySlug(string $slug): array|false
    {
        $sql = "SELECT * FROM {$this->table} WHERE slug = :slug";
        if ($this->softDelete) {
            $sql .= " AND deleted_at IS NULL";
        }
        $sql .= " LIMIT 1";
        return Database::fetch($sql, ['slug' => $slug]);
    }

    /**
     * Get all records
     */
    public function all(string $orderBy = 'id', string $direction = 'DESC'): array
    {
        $direction = strtoupper($direction) === 'ASC' ? 'ASC' : 'DESC';
        $sql = "SELECT * FROM {$this->table}";
        if ($this->softDelete) {
            $sql .= " WHERE deleted_at IS NULL";
        }
        $sql .= " ORDER BY {$orderBy} {$direction}";
        return Database::fetchAll($sql);
    }

    /**
     * Get records with pagination
     */
    public function paginate(int $page = 1, int $perPage = 12, string $orderBy = 'id', string $direction = 'DESC', array $where = []): array
    {
        $direction = strtoupper($direction) === 'ASC' ? 'ASC' : 'DESC';
        $offset = ($page - 1) * $perPage;
        $params = [];

        // Build WHERE clause
        $whereSql = '';
        $conditions = [];
        if ($this->softDelete) {
            $conditions[] = "deleted_at IS NULL";
        }
        foreach ($where as $column => $value) {
            $conditions[] = "{$column} = :{$column}";
            $params[$column] = $value;
        }
        if (!empty($conditions)) {
            $whereSql = ' WHERE ' . implode(' AND ', $conditions);
        }

        // Count total
        $totalSql = "SELECT COUNT(*) FROM {$this->table}{$whereSql}";
        $total = (int)Database::fetchColumn($totalSql, $params);

        // Get records
        $sql = "SELECT * FROM {$this->table}{$whereSql} ORDER BY {$orderBy} {$direction} LIMIT {$perPage} OFFSET {$offset}";
        $records = Database::fetchAll($sql, $params);

        return [
            'data'       => $records,
            'total'      => $total,
            'page'       => $page,
            'per_page'   => $perPage,
            'total_pages'=> (int)ceil($total / $perPage),
        ];
    }

    /**
     * Create a new record
     */
    public function create(array $data): int
    {
        $data = $this->filterFillable($data);

        if ($this->timestamps) {
            $data['created_at'] = date('Y-m-d H:i:s');
            $data['updated_at'] = date('Y-m-d H:i:s');
        }

        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));

        $sql = "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})";
        return (int)Database::insert($sql, $data);
    }

    /**
     * Update a record
     */
    public function update(int $id, array $data): bool
    {
        $data = $this->filterFillable($data);

        if ($this->timestamps) {
            $data['updated_at'] = date('Y-m-d H:i:s');
        }

        $setParts = [];
        foreach ($data as $column => $value) {
            $setParts[] = "{$column} = :{$column}";
        }
        $setClause = implode(', ', $setParts);
        $data['id'] = $id;

        $sql = "UPDATE {$this->table} SET {$setClause} WHERE {$this->primaryKey} = :id";
        return Database::execute($sql, $data) > 0;
    }

    /**
     * Delete a record (soft or hard)
     */
    public function delete(int $id): bool
    {
        if ($this->softDelete) {
            $sql = "UPDATE {$this->table} SET deleted_at = :deleted_at WHERE {$this->primaryKey} = :id";
            return Database::execute($sql, ['id' => $id, 'deleted_at' => date('Y-m-d H:i:s')]) > 0;
        }
        $sql = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = :id";
        return Database::execute($sql, ['id' => $id]) > 0;
    }

    /**
     * Count records
     */
    public function count(array $where = []): int
    {
        $params = [];
        $conditions = [];
        if ($this->softDelete) {
            $conditions[] = "deleted_at IS NULL";
        }
        foreach ($where as $column => $value) {
            $conditions[] = "{$column} = :{$column}";
            $params[$column] = $value;
        }
        $whereSql = !empty($conditions) ? ' WHERE ' . implode(' AND ', $conditions) : '';
        $sql = "SELECT COUNT(*) FROM {$this->table}{$whereSql}";
        return (int)Database::fetchColumn($sql, $params);
    }

    /**
     * Search records with optimized query
     */
    public function search(string $query, array $searchColumns, int $page = 1, int $perPage = 12): array
    {
        $params = [];
        $conditions = [];

        if ($this->softDelete) {
            $conditions[] = "deleted_at IS NULL";
        }

        // Use individual LIKE with parameter binding for better index usage
        $searchParts = [];
        $i = 0;
        foreach ($searchColumns as $col) {
            $paramName = 'search_' . $i;
            $searchParts[] = "{$col} LIKE :{$paramName}";
            $params[$paramName] = '%' . $query . '%';
            $i++;
        }
        $conditions[] = '(' . implode(' OR ', $searchParts) . ')';

        $whereSql = ' WHERE ' . implode(' AND ', $conditions);
        $offset = ($page - 1) * $perPage;

        // Use SQL_CALC_FOUND_ROWS for better performance on large datasets
        $sql = "SELECT SQL_CALC_FOUND_ROWS * FROM {$this->table}{$whereSql} ORDER BY id DESC LIMIT {$perPage} OFFSET {$offset}";
        $records = Database::fetchAll($sql, $params);
        $total = (int)Database::fetchColumn("SELECT FOUND_ROWS()");

        return [
            'data'       => $records,
            'total'      => $total,
            'page'       => $page,
            'per_page'   => $perPage,
            'total_pages'=> (int)ceil($total / $perPage),
        ];
    }

    /**
     * Get records by a specific column value
     */
    public function where(string $column, mixed $value, string $orderBy = 'id', string $direction = 'DESC'): array
    {
        $direction = strtoupper($direction) === 'ASC' ? 'ASC' : 'DESC';
        $sql = "SELECT * FROM {$this->table} WHERE {$column} = :value";
        if ($this->softDelete) {
            $sql .= " AND deleted_at IS NULL";
        }
        $sql .= " ORDER BY {$orderBy} {$direction}";
        return Database::fetchAll($sql, ['value' => $value]);
    }

    /**
     * Filter data to only include fillable fields
     */
    protected function filterFillable(array $data): array
    {
        if (empty($this->fillable)) return $data;
        return array_intersect_key($data, array_flip($this->fillable));
    }

    /**
     * Get the latest N records
     */
    public function latest(int $limit = 10): array
    {
        $sql = "SELECT * FROM {$this->table}";
        if ($this->softDelete) {
            $sql .= " WHERE deleted_at IS NULL";
        }
        $sql .= " ORDER BY created_at DESC LIMIT {$limit}";
        return Database::fetchAll($sql);
    }
}
