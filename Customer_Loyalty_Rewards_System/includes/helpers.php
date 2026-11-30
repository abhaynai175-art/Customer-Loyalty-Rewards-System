<?php
function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
function redirect(string $path): never {
    header('Location: ' . BASE_URL . '/' . ltrim($path, '/'));
    exit;
}
function customer(): ?array { return $_SESSION['customer'] ?? null; }
function admin(): ?array { return $_SESSION['admin'] ?? null; }
function require_customer(): void {
    if (!customer()) redirect('login.php');
}
function require_admin(): void {
    if (!admin()) redirect('admin/login.php');
}
function flash(string $message, string $type = 'success'): void {
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}
function show_flash(): void {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        echo '<div class="alert ' . e($f['type']) . '">' . e($f['message']) . '</div>';
        unset($_SESSION['flash']);
    }
}
function new_token(): string {
    return strtoupper(bin2hex(random_bytes(8)));
}
