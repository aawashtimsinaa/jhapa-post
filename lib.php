<?php
require __DIR__.'/config.php';

$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header("Content-Security-Policy: default-src 'self'; frame-ancestors 'none'; form-action 'self'; base-uri 'self'");
if ($https) header('Strict-Transport-Security: max-age=31536000');

ini_set('session.use_strict_mode', '1');
session_name('jp_session');
session_set_cookie_params(['httponly'=>true, 'secure'=>$https, 'samesite'=>'Strict', 'path'=>'/']);

const CATEGORIES = ['Jhapa', 'Koshi', 'National', 'Politics', 'Sports', 'Business', 'Entertainment', 'World'];

function db() {
    global $DB_HOST, $DB_NAME, $DB_USER, $DB_PASS;
    static $pdo;
    if (!$pdo) {
        try {
            $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $ex) {
            http_response_code(500);
            exit('Database connection failed. Check the details in config.php.');
        }
    }
    return $pdo;
}
function q($sql, $args = []) { $s = db()->prepare($sql); $s->execute($args); return $s; }
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function start() { if (session_status() !== PHP_SESSION_ACTIVE) session_start(); }
function csrf() { start(); return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function csrf_field() { return '<input type="hidden" name="csrf" value="'.csrf().'">'; }
function check_csrf() {
    if (!is_string($_POST['csrf'] ?? null) || !hash_equals(csrf(), $_POST['csrf'])) {
        http_response_code(403); exit('Form expired or too large. Go back, reload and try again.');
    }
}
function post($k) { return is_string($_POST[$k] ?? null) ? trim($_POST[$k]) : ''; }
function require_admin() {
    start();
    header('Cache-Control: no-store');
    if (empty($_SESSION['admin']) || time() - ($_SESSION['seen'] ?? 0) > 1800) {
        $_SESSION = [];
        header('Location: login.php'); exit;
    }
    // log out if the password was changed elsewhere or the account removed
    $row = q('SELECT password FROM admins WHERE id=?', [$_SESSION['admin']])->fetch();
    if (!$row || !hash_equals($_SESSION['ph'], hash('sha256', $row['password']))) {
        $_SESSION = []; header('Location: login.php'); exit;
    }
    $_SESSION['seen'] = time();
}
function page_top($title, $base = '') {
    echo '<!doctype html><html lang="ne"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'
      .e($title).'</title><link rel="stylesheet" href="'.$base.'style.css"></head><body><header><a class="logo" href="'.$base.'index.php">'
      .e(SITE_NAME).'</a></header><nav>';
    echo '<a href="'.$base.'index.php">Home</a>';
    foreach (CATEGORIES as $c) echo '<a href="'.$base.'index.php?cat='.urlencode($c).'">'.e($c).'</a>';
    echo '</nav><main>';
}
function page_end() { echo '</main><footer>&copy; '.date('Y').' '.e(SITE_NAME).'</footer></body></html>'; }
