<?php
declare(strict_types=1);
define('APP_NAME', 'NuraSleep Live Chat');
define('DATA_DIR', __DIR__ . '/data');
define('SETTINGS_FILE', DATA_DIR . '/settings.json');
define('CHATS_DIR', DATA_DIR . '/chats');
define('POLL_SECONDS', 3);
date_default_timezone_set('Asia/Kolkata');
if (!is_dir(DATA_DIR)) mkdir(DATA_DIR, 0750, true);
if (!is_dir(CHATS_DIR)) mkdir(CHATS_DIR, 0750, true);
session_name('nura_chat_session');
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
function settings(): array {
    if (!is_file(SETTINGS_FILE)) return [];
    $v = json_decode((string)file_get_contents(SETTINGS_FILE), true);
    return is_array($v) ? $v : [];
}
function save_settings(array $v): void {
    file_put_contents(SETTINGS_FILE, json_encode($v, JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES), LOCK_EX);
}
function json_response(array $data, int $status=200): never {
    http_response_code($status); header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES); exit;
}
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function require_csrf(): void {
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($_POST['csrf'] ?? '');
    if (!hash_equals(csrf_token(), (string)$token)) json_response(['ok'=>false,'error'=>'Security token expired. Refresh the page.'], 403);
}
function is_admin(): bool { return !empty($_SESSION['is_admin']); }
function require_admin(): void { if (!is_admin()) json_response(['ok'=>false,'error'=>'Admin login required.'], 401); }
function clean_text(string $s, int $max=2000): string {
    $s = trim($s);
    if (mb_strlen($s) > $max) $s = mb_substr($s, 0, $max);
    return $s;
}
function chat_file(string $id): string {
    if (!preg_match('/^[a-f0-9]{24}$/', $id)) json_response(['ok'=>false,'error'=>'Invalid chat ID.'], 400);
    return CHATS_DIR . '/' . $id . '.json';
}
function read_chat(string $id): array {
    $f=chat_file($id); if (!is_file($f)) return [];
    $v=json_decode((string)file_get_contents($f), true); return is_array($v)?$v:[];
}
function write_chat(string $id, array $chat): void {
    file_put_contents(chat_file($id), json_encode($chat, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES), LOCK_EX);
}
function all_chats(): array {
    $out=[]; foreach (glob(CHATS_DIR.'/*.json') ?: [] as $f) {
        $v=json_decode((string)file_get_contents($f),true);
        if (is_array($v)) $out[]=$v;
    }
    usort($out, fn($a,$b)=>strcmp($b['updated_at']??'', $a['updated_at']??''));
    return $out;
}
