<?php
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function input(string $key): string {
    $v = $_POST[$key] ?? $_GET[$key] ?? '';
    return is_string($v) ? trim($v) : '';
}
function go(string $page, string $msg = ''): never {
    if ($msg) $_SESSION['flash'] = $msg;
    header("Location: index.php?page=$page");
    exit;
}
function csrf(): string {
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}
function isPost(): bool { return $_SERVER['REQUEST_METHOD'] === 'POST'; }
function isAdmin(): bool { return ($_SESSION['user']['role'] ?? '') === 'admin'; }
function view(string $name, array $data = []): void {
    extract($data);
    ob_start();
    require __DIR__ . "/../views/$name.php";
    $content = ob_get_clean();
    require __DIR__ . '/../views/layout.php';
}