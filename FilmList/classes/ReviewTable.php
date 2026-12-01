<?php
/**
 * ReviewTable
 *
 * A DatabaseTable for the "review" table.
 * "extends" = it gets every method of DatabaseTable (findAll, insert,
 * update, delete...) and adds a few methods only reviews need.
 *
 * A review is linked to its writer by review.userid -> users.id.
 * The reviewer name is read from the users table with a JOIN, so a
 * renamed user keeps their reviews automatically.
 */
class ReviewTable extends DatabaseTable
{
    // Columns every review query returns ("reviewername" comes from the users table)
    private const COLUMNS = 'review.id, review.reviewtext, review.reviewdate, review.filmid,
                             review.userid, users.username AS reviewername';

    public function __construct(PDO $pdo)
    {
        // Call the constructor of the parent class (DatabaseTable)
        parent::__construct($pdo, 'review', 'id');
    }

    // Reviews together with the film title and poster, newest first.
    // $limit = how many rows, $offset = how many rows to skip (used for pages)
    public function findAllWithFilm(?int $limit = null, int $offset = 0): array
    {
        $sql = 'SELECT ' . self::COLUMNS . ', film.title, film.poster
                FROM review
                JOIN film ON review.filmid = film.id
                LEFT JOIN users ON review.userid = users.id
                ORDER BY review.reviewdate DESC, review.id DESC';

        if ($limit !== null) {
            $sql .= ' LIMIT ' . (int)$limit . ' OFFSET ' . (int)$offset;
        }

        return $this->query($sql)->fetchAll();
    }

    // Reviews of one film, newest first
    public function findByFilm($filmId): array
    {
        $sql = 'SELECT ' . self::COLUMNS . '
                FROM review
                LEFT JOIN users ON review.userid = users.id
                WHERE review.filmid = :filmid
                ORDER BY review.reviewdate DESC, review.id DESC';

        return $this->query($sql, ['filmid' => $filmId])->fetchAll();
    }

    // One review with the reviewer name (false if it does not exist)
    public function findWithReviewer($id)
    {
        $sql = 'SELECT ' . self::COLUMNS . '
                FROM review
                LEFT JOIN users ON review.userid = users.id
                WHERE review.id = :id';

        return $this->query($sql, ['id' => $id])->fetch();
    }
}
