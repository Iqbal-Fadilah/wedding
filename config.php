<?php
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) {
  $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
  session_set_cookie_params(['lifetime'=>0,'path'=>'/','secure'=>$secure,'httponly'=>true,'samesite'=>'Lax']);
  session_start();
}
define('DATA_FILE', __DIR__ . '/data.json');
function wedding_data(): array {
  $raw = @file_get_contents(DATA_FILE);
  $data = $raw ? json_decode($raw, true) : null;
  return is_array($data) ? $data : [];
}
function save_wedding_data(array $data): bool {
  $json = json_encode($data, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
  return $json !== false && file_put_contents(DATA_FILE, $json, LOCK_EX) !== false;
}
function admin_config(): array {
  $file = __DIR__ . '/admin_auth.php';
  return is_file($file) ? (require $file) : [];
}
function is_admin(): bool { return !empty($_SESSION['wedding_admin']); }
function csrf_token(): string {
  if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
  return $_SESSION['csrf'];
}
function require_admin(): void {
  if (!is_admin()) { http_response_code(403); exit('Akses ditolak. Silakan login sebagai admin.'); }
}
function verify_csrf(): void {
  $sent = $_POST['csrf'] ?? '';
  if (!$sent || !hash_equals(csrf_token(), $sent)) { http_response_code(419); exit('Sesi formulir tidak valid. Muat ulang halaman.'); }
}
function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
