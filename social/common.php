<?php
// social/common.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../db.php';

$configs = require __DIR__ . '/../oauth_config.php';

/** simple CSRF-ish state generator */
function oauth_generate_state(string $provider): string
{
    $state = bin2hex(random_bytes(16));
    $_SESSION['oauth_state_' . $provider] = $state;
    return $state;
}

function oauth_validate_state(string $provider, ?string $state): bool
{
    $key = 'oauth_state_' . $provider;
    if (!isset($_SESSION[$key]) || !$state || $state !== $_SESSION[$key]) {
        return false;
    }
    unset($_SESSION[$key]); // one-time use
    return true;
}

/** generic curl helper */
function http_request(string $url, string $method = 'GET', array $headers = [], array $body = []): array
{
    $ch = curl_init();

    if ($method === 'GET' && !empty($body)) {
        $url .= (strpos($url, '?') === false ? '?' : '&') . http_build_query($body);
    }

    curl_setopt_array($ch, [
        CURLOPT_URL            => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT        => 15,
        CURLOPT_HTTPHEADER     => $headers,
    ]);

    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($body));
    }

    $response = curl_exec($ch);
    $status   = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    $err      = curl_error($ch);
    curl_close($ch);

    return [
        'status' => $status,
        'body'   => $response,
        'error'  => $err,
    ];
}

/**
 * สร้าง/หา user จาก provider แล้ว login เข้า session
 * $provider: 'google' | 'facebook' | 'github' | 'linkedin'
 */
function handle_social_login(string $provider, string $providerId, ?string $email, ?string $name): void
{
    global $pdo;

    // 1) หา user เดิมจาก provider/provider_id
    $stmt = $pdo->prepare('SELECT * FROM users WHERE provider = ? AND provider_id = ? LIMIT 1');
    $stmt->execute([$provider, $providerId]);
    $user = $stmt->fetch();

    if (!$user && $email) {
        // 2) ถ้าไม่เจอ ลองหาโดย email (อาจเคยสมัคร local หรือเจ้าอื่น)
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
    }

    if ($user) {
        // 3) อัปเดต provider / provider_id / name ถ้าเปลี่ยน
        $stmt = $pdo->prepare(
            'UPDATE users
             SET provider = ?, provider_id = ?, name = COALESCE(?, name)
             WHERE id = ?'
        );
        $stmt->execute([$provider, $providerId, $name, $user['id']]);
        $userId = $user['id'];
    } else {
        // 4) ถ้าไม่เจอเลย → สร้างใหม่
        $displayName = $name ?: 'Unknown User';
        $stmt = $pdo->prepare(
            'INSERT INTO users (name, email, provider, provider_id)
             VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$displayName, $email, $provider, $providerId]);
        $userId = (int)$pdo->lastInsertId();
    }

    // 5) login
    $_SESSION['user_id']   = $userId;
    $_SESSION['user_name'] = $name ?: ($user['name'] ?? 'User');
    $_SESSION['provider']  = $provider;

    header('Location: ' . BASE_URL . '/protected.php');
    exit;
}
