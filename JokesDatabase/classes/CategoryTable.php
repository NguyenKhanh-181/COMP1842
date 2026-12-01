<?php
class CategoryTable extends DatabaseTable
{
    public function __construct(PDO $pdo)
    {
        parent::__construct($pdo, 'category', 'id');
    }

    public function findAllWithCount(): array
    {
        $sql = 'SELECT category.id, category.name, category.description, category.icon,
                       COUNT(jokes.id) AS jokecount
                FROM category
                LEFT JOIN jokes ON jokes.categoryid = category.id
                GROUP BY category.id, category.name, category.description, category.icon
                ORDER BY category.name';
        return $this->query($sql)->fetchAll();
    }
}
