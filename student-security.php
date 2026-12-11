<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}
function valid_student_csrf($method, $token) {
    return $method === 'POST' && is_string($token) && hash_equals($_SESSION['csrf'], $token);
}
function require_student_csrf() {
    if (!valid_student_csrf($_SERVER['REQUEST_METHOD'] ?? '', $_POST['csrf'] ?? null)) {
        http_response_code(403);
        exit('Invalid request');
    }
}
function student_csrf_field() {
    return '<input type="hidden" name="csrf" value="' . htmlspecialchars($_SESSION['csrf'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '">';
}
