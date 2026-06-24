<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Response;
use App\Core\Validator;
use App\Models\Repository;

class AuthController extends Controller
{
    private Repository $repo;

    public function __construct()
    {
        $this->repo = new Repository();
    }

    public function login(): void
    {
        $this->view('auth_login');
    }

    public function authenticate(): void
    {
        $role = in_array($_POST['role'] ?? 'user', ['user', 'author', 'admin'], true) ? $_POST['role'] : 'user';
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $table = match ($role) {
            'author' => 'authors',
            'admin' => 'admins',
            default => 'users',
        };

        $account = $this->repo->one("SELECT * FROM {$table} WHERE email = :email AND status != 'blocked'", ['email' => $email]);
        if (!$account || !password_verify($password, $account['password_hash'])) {
            Response::flash('danger', 'Invalid email or password.');
            Response::redirect('/login');
        }
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $account['id'];
        $_SESSION['role'] = $role;
        $_SESSION['name'] = $account['name'];
        $_SESSION['profile_image'] = $account['profile_image'] ?? null;
        Response::redirect($role === 'admin' ? '/admin' : ($role === 'author' ? '/author' : '/dashboard'));
    }

    public function googleRedirect(): void
    {
        $role = ($_GET['role'] ?? 'user') === 'author' ? 'author' : 'user';
        $google = config('google_oauth', []);
        if (empty($google['client_id']) || empty($google['client_secret'])) {
            Response::flash('warning', 'Google sign-in is ready, but GOOGLE_CLIENT_ID and GOOGLE_CLIENT_SECRET are not configured yet.');
            Response::redirect('/login');
        }

        $state = bin2hex(random_bytes(24));
        $_SESSION['google_oauth_state'] = $state;
        $_SESSION['google_oauth_role'] = $role;

        $query = http_build_query([
            'client_id' => $google['client_id'],
            'redirect_uri' => $google['redirect_uri'],
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'access_type' => 'online',
            'prompt' => 'select_account',
        ]);

        $this->redirectExternal('https://accounts.google.com/o/oauth2/v2/auth?' . $query);
    }

    public function googleCallback(): void
    {
        if (!empty($_GET['error'])) {
            Response::flash('danger', 'Google sign-in was cancelled.');
            Response::redirect('/login');
        }

        $state = $_GET['state'] ?? '';
        if (!$state || empty($_SESSION['google_oauth_state']) || !hash_equals($_SESSION['google_oauth_state'], $state)) {
            Response::flash('danger', 'Google sign-in session expired. Please try again.');
            Response::redirect('/login');
        }

        $code = $_GET['code'] ?? '';
        if (!$code) {
            Response::flash('danger', 'Google did not return a sign-in code.');
            Response::redirect('/login');
        }

        $role = ($_SESSION['google_oauth_role'] ?? 'user') === 'author' ? 'author' : 'user';
        unset($_SESSION['google_oauth_state'], $_SESSION['google_oauth_role']);

        try {
            $profile = $this->googleProfile($code);
        } catch (\RuntimeException $exception) {
            Response::flash('danger', $exception->getMessage());
            Response::redirect('/login');
        }

        if (empty($profile['email']) || empty($profile['sub'])) {
            Response::flash('danger', 'Google did not provide the required account details.');
            Response::redirect('/login');
        }

        $table = $role === 'author' ? 'authors' : 'users';
        $account = $this->repo->one("SELECT * FROM {$table} WHERE google_id=:google_id OR email=:email LIMIT 1", [
            'google_id' => $profile['sub'],
            'email' => $profile['email'],
        ]);

        if ($account && ($account['status'] ?? 'active') === 'blocked') {
            Response::flash('danger', 'This account is blocked. Contact support.');
            Response::redirect('/login');
        }

        if (!$account) {
            $id = $this->repo->insert($table, [
                'name' => trim($profile['name'] ?? '') ?: strtok($profile['email'], '@'),
                'email' => $profile['email'],
                'password_hash' => password_hash(bin2hex(random_bytes(24)), PASSWORD_DEFAULT),
                'google_id' => $profile['sub'],
                'profile_image' => $profile['picture'] ?? null,
                'email_verified_at' => date('Y-m-d H:i:s'),
            ]);
            $account = $this->repo->one("SELECT * FROM {$table} WHERE id=:id", ['id' => $id]);
        } else {
            $updates = [
                'google_id' => $account['google_id'] ?: $profile['sub'],
                'email_verified_at' => $account['email_verified_at'] ?: date('Y-m-d H:i:s'),
            ];
            if (empty($account['profile_image']) && !empty($profile['picture'])) {
                $updates['profile_image'] = $profile['picture'];
            }
            $this->repo->update($table, $updates, 'id=:id', ['id' => $account['id']]);
            $account = $this->repo->one("SELECT * FROM {$table} WHERE id=:id", ['id' => $account['id']]);
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $account['id'];
        $_SESSION['role'] = $role;
        $_SESSION['name'] = $account['name'];
        $_SESSION['profile_image'] = $account['profile_image'] ?? null;
        Response::redirect($role === 'author' ? '/author' : '/dashboard');
    }

    public function register(): void
    {
        $this->view('auth_register');
    }

    public function store(): void
    {
        $role = ($_POST['role'] ?? 'user') === 'author' ? 'author' : 'user';
        $errors = Validator::required($_POST, ['name', 'email', 'password']);
        if (!Validator::email($_POST['email'] ?? '')) {
            $errors['email'] = 'Use a valid email address.';
        }
        if (strlen($_POST['password'] ?? '') < 8) {
            $errors['password'] = 'Password must be at least 8 characters.';
        }
        if ($errors) {
            Response::flash('danger', implode(' ', $errors));
            Response::redirect('/register');
        }

        $table = $role === 'author' ? 'authors' : 'users';
        $exists = $this->repo->one("SELECT id FROM {$table} WHERE email=:email", ['email' => $_POST['email']]);
        if ($exists) {
            Response::flash('danger', 'This email is already registered. Please login instead.');
            Response::redirect('/register');
        }

        $id = $this->repo->insert($table, [
            'name' => trim($_POST['name']),
            'email' => trim($_POST['email']),
            'password_hash' => password_hash($_POST['password'], PASSWORD_DEFAULT),
            'contact_number' => trim($_POST['contact_number'] ?? ''),
            'city' => trim($_POST['city'] ?? ''),
            'bio' => trim($_POST['bio'] ?? ''),
            'email_verified_at' => date('Y-m-d H:i:s'),
        ]);

        $accountType = $role === 'author' ? 'author' : 'user';
        $token = $this->createToken();
        $this->repo->insert('email_verifications', [
            'account_type' => $accountType,
            'account_id' => $id,
            'token_hash' => hash('sha256', $token),
            'expires_at' => date('Y-m-d H:i:s', time() + 86400),
        ]);
        $this->queueMail(trim($_POST['email']), trim($_POST['name']), 'Verify your Planet Book account', 'Open this link to verify your account: ' . url('/verify-email/' . $token));

        Response::flash('success', 'Account created. You can sign in now.');
        Response::redirect('/login');
    }

    public function forgot(): void
    {
        $this->view('auth_forgot');
    }

    public function sendReset(): void
    {
        $role = in_array($_POST['role'] ?? 'user', ['user', 'author', 'admin'], true) ? $_POST['role'] : 'user';
        $table = match ($role) {
            'author' => 'authors',
            'admin' => 'admins',
            default => 'users',
        };
        $account = $this->repo->one("SELECT id, name, email FROM {$table} WHERE email=:email AND status != 'blocked'", ['email' => trim($_POST['email'] ?? '')]);
        if ($account) {
            $token = $this->createToken();
            $this->repo->insert('password_resets', [
                'account_type' => $role,
                'account_id' => $account['id'],
                'token_hash' => hash('sha256', $token),
                'expires_at' => date('Y-m-d H:i:s', time() + 3600),
            ]);
            $this->queueMail($account['email'], $account['name'], 'Reset your Planet Book password', 'Open this link within 1 hour to reset your password: ' . url('/reset-password/' . $token));
        }
        Response::flash('success', 'If the account exists, a reset link has been queued for email delivery.');
        Response::redirect('/forgot-password');
    }

    public function reset(string $token): void
    {
        $reset = $this->validToken('password_resets', $token);
        if (!$reset) {
            Response::flash('danger', 'This reset link is invalid or expired.');
            Response::redirect('/forgot-password');
        }
        $this->view('auth_reset', ['token' => $token]);
    }

    public function updatePassword(string $token): void
    {
        $reset = $this->validToken('password_resets', $token);
        if (!$reset) {
            Response::flash('danger', 'This reset link is invalid or expired.');
            Response::redirect('/forgot-password');
        }
        if (strlen($_POST['password'] ?? '') < 8 || ($_POST['password'] ?? '') !== ($_POST['password_confirmation'] ?? '')) {
            Response::flash('danger', 'Use matching passwords with at least 8 characters.');
            Response::redirect('/reset-password/' . $token);
        }
        $table = match ($reset['account_type']) {
            'author' => 'authors',
            'admin' => 'admins',
            default => 'users',
        };
        $this->repo->execute("UPDATE {$table} SET password_hash=:hash WHERE id=:id", [
            'hash' => password_hash($_POST['password'], PASSWORD_DEFAULT),
            'id' => $reset['account_id'],
        ]);
        $this->repo->execute('UPDATE password_resets SET used_at=NOW() WHERE id=:id', ['id' => $reset['id']]);
        Response::flash('success', 'Password updated. You can sign in now.');
        Response::redirect('/login');
    }

    public function verifyEmail(string $token): void
    {
        $verification = $this->validToken('email_verifications', $token);
        if (!$verification) {
            Response::flash('danger', 'This verification link is invalid or expired.');
            Response::redirect('/login');
        }
        $table = $verification['account_type'] === 'author' ? 'authors' : 'users';
        $this->repo->execute("UPDATE {$table} SET email_verified_at=NOW() WHERE id=:id", ['id' => $verification['account_id']]);
        $this->repo->execute('UPDATE email_verifications SET used_at=NOW() WHERE id=:id', ['id' => $verification['id']]);
        Response::flash('success', 'Email verified. You can sign in now.');
        Response::redirect('/login');
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
        Response::redirect('/');
    }

    private function createToken(): string
    {
        return bin2hex(random_bytes(32));
    }

    private function validToken(string $table, string $token): ?array
    {
        return $this->repo->one("SELECT * FROM {$table} WHERE token_hash=:token_hash AND used_at IS NULL AND expires_at > NOW()", [
            'token_hash' => hash('sha256', $token),
        ]);
    }

    private function queueMail(string $email, string $name, string $subject, string $body): void
    {
        $this->repo->insert('mail_queue', [
            'recipient_email' => $email,
            'recipient_name' => $name,
            'subject' => $subject,
            'body' => $body,
            'status' => 'queued',
        ]);

        $log = __DIR__ . '/../../storage/mail.log';
        if (!is_dir(dirname($log))) {
            mkdir(dirname($log), 0775, true);
        }
        file_put_contents($log, '[' . date('Y-m-d H:i:s') . '] ' . $email . ' | ' . $subject . PHP_EOL . $body . PHP_EOL . PHP_EOL, FILE_APPEND);
    }

    private function googleProfile(string $code): array
    {
        $google = config('google_oauth', []);
        $token = $this->postJson('https://oauth2.googleapis.com/token', [
            'code' => $code,
            'client_id' => $google['client_id'] ?? '',
            'client_secret' => $google['client_secret'] ?? '',
            'redirect_uri' => $google['redirect_uri'] ?? '',
            'grant_type' => 'authorization_code',
        ]);

        if (empty($token['access_token'])) {
            throw new \RuntimeException('Google sign-in failed while requesting the access token.');
        }

        $profile = $this->getJson('https://www.googleapis.com/oauth2/v3/userinfo', [
            'Authorization: Bearer ' . $token['access_token'],
        ]);
        if (empty($profile)) {
            throw new \RuntimeException('Google sign-in failed while reading the profile.');
        }

        return $profile;
    }

    private function postJson(string $url, array $payload): array
    {
        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => "Content-Type: application/x-www-form-urlencoded\r\nAccept: application/json\r\n",
                'content' => http_build_query($payload),
                'ignore_errors' => true,
                'timeout' => 15,
            ],
        ]);

        return $this->decodeJson((string) @file_get_contents($url, false, $context));
    }

    private function getJson(string $url, array $headers): array
    {
        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => implode("\r\n", array_merge($headers, ['Accept: application/json'])) . "\r\n",
                'ignore_errors' => true,
                'timeout' => 15,
            ],
        ]);

        return $this->decodeJson((string) @file_get_contents($url, false, $context));
    }

    private function decodeJson(string $json): array
    {
        $data = json_decode($json, true);
        return is_array($data) ? $data : [];
    }

    private function redirectExternal(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }
}
