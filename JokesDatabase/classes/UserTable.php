<?php
class UserTable extends DatabaseTable
{
    public function __construct(PDO $pdo)
    {
        parent::__construct($pdo, 'users', 'id');
    }

    // Users with how many jokes each one wrote
    public function findAllWithCount(): array
    {
        $sql = 'SELECT users.id, users.username, users.email, users.role, users.banned,
                       COUNT(jokes.id) AS jokecount
                FROM users
                LEFT JOIN jokes ON jokes.authorid = users.id
                GROUP BY users.id, users.username, users.email, users.role, users.banned
                ORDER BY users.role, users.username';
        return $this->query($sql)->fetchAll();
    }

    public function findByUsername(string $username)
    {
        $sql = 'SELECT * FROM users WHERE username = :username';
        return $this->query($sql, ['username' => $username])->fetch();
    }

    // Is the name used by another account? ($exceptId = the account being edited)
    public function usernameTaken(string $username, $exceptId = 0): bool
    {
        $sql = 'SELECT COUNT(*) FROM users WHERE username = :username AND id <> :id';
        return $this->query($sql, ['username' => $username, 'id' => $exceptId])->fetchColumn() > 0;
    }

    public function createUser(string $username, string $password, string $email, string $role = 'user'): int
    {
        return $this->insert([
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role'     => $role,
            'email'    => $email
        ]);
    }

    // Ban (true) or unban (false) an account: users.banned = 1 or 0
    public function setBanned($id, bool $banned): void
    {
        $this->update([
            'id'     => $id,
            'banned' => $banned ? 1 : 0
        ]);
    }

    public function changePassword($id, string $newPassword): void
    {
        $this->update([
            'id'       => $id,
            'password' => password_hash($newPassword, PASSWORD_DEFAULT)
        ]);
    }
}
