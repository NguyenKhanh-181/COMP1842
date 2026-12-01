<?php
class Authentication
{
    private UserTable $users;

    public function __construct(string $sessionName, UserTable $users)
    {
        $this->users = $users;

        if (session_status() === PHP_SESSION_NONE) {
            // Own session name: a login on another localhost site is not shared with this one
            session_name($sessionName);
            // httponly = JavaScript cannot read the session cookie
            session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
            session_start();
        }

        // Small security headers: no showing this site inside another site's frame
        header('X-Frame-Options: DENY');
        header('X-Content-Type-Options: nosniff');

        $this->refreshUser();
    }

    // Load the logged-in user again from the database on every page.
    // So when an admin changes someone's role or deletes their account,
    // it works straight away (not only after that person logs out).
    private function refreshUser(): void
    {
        if (!$this->isLoggedIn()) {
            return;
        }

        $user = $this->users->findById($this->getUserId());

        if (!$user || !empty($user['banned'])) {
            // The account was deleted or banned: log this person out
            // (the CSRF token and flash message are kept so the session still works)
            unset($_SESSION['loggedin'], $_SESSION['userid'], $_SESSION['username'], $_SESSION['role']);

            if ($user) {
                $this->setFlash('Your account has been banned. Please contact the admin.');
            }
            return;
        }

        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
    }

    /* ===== Who is logged in? ===== */

    public function isLoggedIn(): bool
    {
        return isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true
            && !empty($_SESSION['userid']);
    }

    public function isAdmin(): bool
    {
        return $this->isLoggedIn() && $this->getRole() === 'admin';
    }

    public function getUserId(): int
    {
        return (int)($_SESSION['userid'] ?? 0);
    }

    public function getUsername(): string
    {
        return $_SESSION['username'] ?? '';
    }

    public function getRole(): string
    {
        return $_SESSION['role'] ?? '';
    }

    // Owner of the joke OR admin
    public function canManageJoke(array $joke): bool
    {
        if ($this->isAdmin()) {
            return true;
        }
        return $this->isLoggedIn() && (int)$joke['authorid'] === $this->getUserId();
    }

    /* ===== Login / logout ===== */

    // Check username + password.
    // Returns 'ok' (logged in), 'banned' (account is banned) or 'wrong' (bad username/password)
    public function login(UserTable $users, string $username, string $password): string
    {
        $user = $users->findByUsername($username);

        // password_verify compares the typed password with the hash in the database
        if (!$user || !password_verify($password, $user['password'])) {
            return 'wrong';
        }

        // Checked AFTER the password, so strangers cannot find out who is banned
        if (!empty($user['banned'])) {
            return 'banned';
        }

        $this->startUserSession($user);
        return 'ok';
    }

    // Remember this user in the session (used by login and register)
    public function startUserSession(array $user): void
    {
        // New session id after login (stops session fixation)
        session_regenerate_id(true);
        $_SESSION['loggedin'] = true;
        $_SESSION['userid']   = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role']     = $user['role'];
    }

    // Used when an admin renames their own account
    public function updateUsername(string $newUsername): void
    {
        $_SESSION['username'] = $newUsername;
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
    }

    /* ===== Page protection ===== */

    // Guests are sent to the login page
    public function requireLogin(): void
    {
        if (!$this->isLoggedIn()) {
            header('location: login.php?required=1');
            exit;
        }
    }

    // Stop the page and show "Access denied" if the user is not an admin
    public function requireAdmin(): void
    {
        if (!$this->isAdmin()) {
            $this->showAccessDenied('This page is for admins only.');
        }
    }

    public function showAccessDenied(string $reason): void
    {
        http_response_code(403);
        $auth = $this;              // the templates use $auth
        $title = 'Access denied';
        ob_start();
        include __DIR__ . '/../templates/accessdenied.html.php';
        $output = ob_get_clean();
        include __DIR__ . '/../templates/layout.html.php';
        exit;
    }

    /* ===== Flash message: shown once at the top of the next page ===== */

    public function setFlash(string $message): void
    {
        $_SESSION['flash'] = $message;
    }

    // Returns the message (or '') and removes it so it only shows once
    public function getFlash(): string
    {
        $message = $_SESSION['flash'] ?? '';
        unset($_SESSION['flash']);
        return $message;
    }

    /* ===== CSRF protection =====
       Each form gets a secret token. A fake form on another website
       does not know the token, so its request is refused. */

    public function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    // Put this inside every <form method="post">
    public function csrfField(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . $this->csrfToken() . '">';
    }

    // Called on every page: refuse a POST without the right token
    public function checkCsrf(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        $sessionToken = $_SESSION['csrf_token'] ?? '';
        $formToken = $_POST['csrf_token'] ?? '';

        if ($sessionToken === '' || !is_string($formToken) || !hash_equals($sessionToken, $formToken)) {
            $this->showAccessDenied('This form has expired. Please go back, reload the page and try again.');
        }
    }
}
