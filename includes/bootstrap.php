<?php
// Common code used by all three pages.
require_once __DIR__ . '/../config.php';

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'
    ]);
    session_start();
}

date_default_timezone_set('Asia/Karachi');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header("Content-Security-Policy: default-src 'self'; style-src 'self'; script-src 'self'; img-src 'self'; form-action 'self'; base-uri 'self'; frame-ancestors 'none'");

const CATEGORIES = ['Classroom', 'Laboratory', 'Furniture', 'Electricity', 'Internet Connectivity'];
const STATUSES = ['Pending', 'In Progress', 'Resolved'];
const LIMITS = ['title' => 100, 'location' => 50, 'description' => 1000];

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                DB_USER,
                DB_PASSWORD,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
            $pdo->exec("SET time_zone = '+05:00'");
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            http_response_code(503);
            exit('Database unavailable. Start MySQL in XAMPP, import database/campus_complaints.sql in phpMyAdmin, and check config.php.');
        }
    }
    return $pdo;
}

// Escape all user-supplied text before displaying it in HTML.
function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function post_text(string $key): string {
    return isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : '';
}

function redirect(string $page): never {
    header('Location: ' . $page);
    exit;
}

function dashboard_for(string $role): string {
    return $role === 'admin' ? 'admin.php' : 'student.php';
}

function require_role(string $role): array {
    if (!isset($_SESSION['user'])) {
        redirect('index.php');
    }
    if ($_SESSION['user']['role'] !== $role) {
        http_response_code(403);
        exit('Access denied. You do not have permission to open this page.');
    }
    return $_SESSION['user'];
}

// Forms include a random token to prevent unwanted cross-site submissions.
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function check_csrf(): void {
    if (!hash_equals(csrf_token(), post_text('_csrf'))) {
        http_response_code(403);
        exit('Invalid or expired form. Refresh the page and try again.');
    }
}

function flash(string $message): void {
    $_SESSION['message'] = $message;
}

function take_message(): string {
    $message = $_SESSION['message'] ?? '';
    unset($_SESSION['message']);
    return $message;
}

function status_class(string $status): string {
    return strtolower(str_replace(' ', '-', $status));
}

function text_length(string $text): int {
    // Count Unicode characters, not bytes. HTML and PHP share the same limits.
    return preg_match_all('/./us', str_replace("\r\n", "\n", $text)) ?: 0;
}
