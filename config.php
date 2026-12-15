<?php
// ===== Smart City - central config =====
// প্রজেক্ট ফোল্ডারের নাম বদলালে শুধু এই লাইনটা বদলান
define('BASE_URL', '/smart_city');

// Session secure করা + শুরু করা
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => !empty($_SERVER['HTTPS']),
    ]);
    session_start();
}

// ===== CSRF protection =====
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="'
         . htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') . '">';
}

function csrf_verify(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return;
    }
    $sent = $_POST['csrf_token'] ?? '';
    if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
        http_response_code(419);
        die('Security token mismatch. Page reload দিয়ে আবার চেষ্টা করুন।');
    }
}

// ===== Input helpers =====
function post_str(string $key): string {
    $v = $_POST[$key] ?? '';
    return is_string($v) ? trim($v) : '';
}

function post_int(string $key): int {
    return (int)($_POST[$key] ?? 0);
}

function valid_date(string $d): bool {
    $x = DateTime::createFromFormat('Y-m-d', $d);
    return $x !== false && $x->format('Y-m-d') === $d;
}

// Database error → user-friendly message (internal detail শুধু error log-এ যায়)
function db_error_message($conn, string $default): string {
    $code = mysqli_errno($conn);
    error_log('[smart_city] MySQL error ' . $code . ': ' . mysqli_error($conn));
    switch ($code) {
        case 1062: return 'This record already exists (duplicate value).';
        case 1451: return 'Cannot delete: related records exist (e.g. payments or complaints).';
        case 1452: return 'Selected citizen / ward does not exist.';
        case 1406: return 'One of the values is too long.';
        default:   return $default;
    }
}
