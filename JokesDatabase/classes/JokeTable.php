<?php
class JokeTable extends DatabaseTable
{
    public function __construct(PDO $pdo)
    {
        // Call the constructor of the parent class (DatabaseTable)
        parent::__construct($pdo, 'jokes', 'id');
    }

    // Jokes with author name and category, newest first (optionally one category).
    // $limit = how many rows, $offset = how many rows to skip (used for pages)
    public function findAllWithDetails(int $categoryId = 0, ?int $limit = null, int $offset = 0): array
    {
        $sql = 'SELECT jokes.id, jokes.joketext, jokes.jokedate, jokes.image, jokes.type,
                       jokes.authorid, jokes.categoryid,
                       users.username,
                       category.name AS categoryname, category.icon AS categoryicon
                FROM jokes
                LEFT JOIN users ON jokes.authorid = users.id
                LEFT JOIN category ON jokes.categoryid = category.id';
        $parameters = [];

        if ($categoryId) {
            $sql .= ' WHERE jokes.categoryid = :categoryid';
            $parameters['categoryid'] = $categoryId;
        }

        $sql .= ' ORDER BY jokes.jokedate DESC, jokes.id DESC';

        if ($limit !== null) {
            $sql .= ' LIMIT ' . (int)$limit . ' OFFSET ' . (int)$offset;
        }

        return $this->query($sql, $parameters)->fetchAll();
    }

    // One random text joke for the home page
    public function findRandomJoke()
    {
        $sql = 'SELECT jokes.joketext, jokes.authorid, jokes.categoryid, users.username,
                       category.name AS categoryname, category.icon AS categoryicon
                FROM jokes
                LEFT JOIN users ON jokes.authorid = users.id
                LEFT JOIN category ON jokes.categoryid = category.id
                WHERE jokes.type = "joke"
                ORDER BY RAND() LIMIT 1';
        return $this->query($sql)->fetch();
    }

    public function findLatestMemes(int $limit = 6): array
    {
        $sql = 'SELECT jokes.id, jokes.joketext, jokes.image, users.username
                FROM jokes
                LEFT JOIN users ON jokes.authorid = users.id
                WHERE jokes.type = "meme"
                ORDER BY jokes.jokedate DESC, jokes.id DESC
                LIMIT ' . $limit;
        return $this->query($sql)->fetchAll();
    }

    // When a category is deleted its jokes stay, they become "Uncategorised"
    public function uncategorise($categoryId): void
    {
        $this->query('UPDATE jokes SET categoryid = NULL WHERE categoryid = :id', ['id' => $categoryId]);
    }

    // When a user is deleted their jokes stay, the author becomes "former member"
    public function removeAuthor($userId): void
    {
        $this->query('UPDATE jokes SET authorid = NULL WHERE authorid = :id', ['id' => $userId]);
    }
}
