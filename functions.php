<?php
declare(strict_types=1);

function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): never {
    header('Location: ' . BASE_URL . '/' . ltrim($path, '/'));
    exit;
}

function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool {
    return isset($_SESSION['user']['id']);
}

function is_admin(): bool {
    return isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin';
}

function require_login(): void {
    if (!is_logged_in()) {
        redirect('login.php');
    }
}

function require_admin(): void {
    if (!is_admin()) {
        http_response_code(403);
        die('Access denied.');
    }
}

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(): void {
    $token = $_POST['csrf_token'] ?? '';
    if (!$token || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(419);
        die('Invalid CSRF token.');
    }
}

function client_ip(): string {
    return $_SERVER['REMOTE_ADDR'] ?? 'unknown';
}

function log_event(mysqli $conn, string $event_type, string $details = ''): void {
    $user_id = isset($_SESSION['user']['id']) ? (int)$_SESSION['user']['id'] : null;
    $username = $_SESSION['user']['username'] ?? null;
    $ip = client_ip();
    $user_agent = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 500);
    $uri = substr($_SERVER['REQUEST_URI'] ?? '', 0, 500);

    $stmt = $conn->prepare(
        "INSERT INTO activity_logs (user_id, username, event_type, details, ip_address, user_agent, request_uri)
         VALUES (?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("issssss", $user_id, $username, $event_type, $details, $ip, $user_agent, $uri);
    $stmt->execute();

    $entry = [
        'timestamp' => date('c'),
        'event_type' => $event_type,
        'user_id' => $user_id,
        'username' => $username,
        'ip' => $ip,
        'request_uri' => $uri,
        'details' => $details
    ];

    $log_dir = __DIR__ . '/logs';
    if (!is_dir($log_dir)) {
        @mkdir($log_dir, 0775, true);
    }
    @file_put_contents(
        $log_dir . '/activity.log',
        json_encode($entry, JSON_UNESCAPED_SLASHES) . PHP_EOL,
        FILE_APPEND | LOCK_EX
    );
}

function cart_count(): int {
    return array_sum($_SESSION['cart'] ?? []);
}

function money(float $amount): string {
    return '₹' . number_format($amount, 2);
}

function get_product(mysqli $conn, int $id): ?array {
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ? AND is_active = 1");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    return $row ?: null;
}
?>
