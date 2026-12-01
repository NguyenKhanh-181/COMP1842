<?php
/**
 * DatabaseTable
 *
 * One object of this class looks after ONE table in the database
 * (for example the "film" table). It has the usual CRUD methods,
 * so the pages do not need to write the same SQL again and again.
 *
 *   $filmsTable = new DatabaseTable($pdo, 'film', 'id');
 *   $films = $filmsTable->findAll();
 *   $film  = $filmsTable->findById(3);
 *
 * Table and column names always come from our own code, never from
 * what the user typed. Values are always sent as PDO parameters.
 */
class DatabaseTable
{
    // "protected" = only this class and its child classes can use them
    protected PDO $pdo;
    protected string $table;
    protected string $primaryKey;

    public function __construct(PDO $pdo, string $table, string $primaryKey = 'id')
    {
        $this->pdo = $pdo;
        $this->table = $table;
        $this->primaryKey = $primaryKey;
    }

    // Prepare + execute any SQL with named parameters
    protected function query(string $sql, array $parameters = []): PDOStatement
    {
        $statement = $this->pdo->prepare($sql);
        $statement->execute($parameters);
        return $statement;
    }

    // Number of rows (optionally only rows where $column = $value)
    public function total(?string $column = null, $value = null): int
    {
        $sql = 'SELECT COUNT(*) FROM `' . $this->table . '`';
        $parameters = [];

        if ($column !== null) {
            $sql .= ' WHERE `' . $column . '` = :value';
            $parameters['value'] = $value;
        }

        return (int)$this->query($sql, $parameters)->fetchColumn();
    }

    // One row by its primary key (false if it does not exist)
    public function findById($id)
    {
        $sql = 'SELECT * FROM `' . $this->table . '` WHERE `' . $this->primaryKey . '` = :id';
        return $this->query($sql, ['id' => $id])->fetch();
    }

    // All rows where $column = $value
    public function find(string $column, $value, ?string $orderBy = null): array
    {
        $sql = 'SELECT * FROM `' . $this->table . '` WHERE `' . $column . '` = :value';

        if ($orderBy !== null) {
            $sql .= ' ORDER BY ' . $orderBy;
        }

        return $this->query($sql, ['value' => $value])->fetchAll();
    }

    // Every row of the table
    public function findAll(?string $orderBy = null): array
    {
        $sql = 'SELECT * FROM `' . $this->table . '`';

        if ($orderBy !== null) {
            $sql .= ' ORDER BY ' . $orderBy;
        }

        return $this->query($sql)->fetchAll();
    }

    // Add a new row. $fields = ['column' => value, ...]. Returns the new id.
    public function insert(array $fields): int
    {
        $columns = [];
        foreach (array_keys($fields) as $column) {
            $columns[] = '`' . $column . '` = :' . $column;
        }

        $sql = 'INSERT INTO `' . $this->table . '` SET ' . implode(', ', $columns);
        $this->query($sql, $fields);

        return (int)$this->pdo->lastInsertId();
    }

    // Change a row. $fields must contain the primary key (e.g. 'id' => 5).
    public function update(array $fields): void
    {
        $columns = [];
        foreach (array_keys($fields) as $column) {
            if ($column !== $this->primaryKey) {
                $columns[] = '`' . $column . '` = :' . $column;
            }
        }

        $sql = 'UPDATE `' . $this->table . '` SET ' . implode(', ', $columns)
             . ' WHERE `' . $this->primaryKey . '` = :primaryKey';

        $fields['primaryKey'] = $fields[$this->primaryKey];
        unset($fields[$this->primaryKey]);

        $this->query($sql, $fields);
    }

    // Delete one row by its primary key
    public function delete($id): void
    {
        $sql = 'DELETE FROM `' . $this->table . '` WHERE `' . $this->primaryKey . '` = :id';
        $this->query($sql, ['id' => $id]);
    }

    // Delete every row where $column = $value
    public function deleteWhere(string $column, $value): void
    {
        $sql = 'DELETE FROM `' . $this->table . '` WHERE `' . $column . '` = :value';
        $this->query($sql, ['value' => $value]);
    }
}
