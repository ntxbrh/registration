<?php
// social/github_callback.php
require_once __DIR__ . '/common.php';

$cfg = $configs['github'];

if (!isset($_GET['code']) || !oauth_validate_state('github', $_GET['state'] ?? null)) {
    die('Invalid state or missing code');
}

$code = $_GET['code'];

$tokenRes = http_request(
    $cfg['token_url'],
    'POST',
    ['Accept: application/json', 'Content-Type: application/x-www-form-urlencoded'],
    [
        'client_id'     => $cfg['client_id'],
        'client_secret' => $cfg['client_secret'],
        'code'          => $code,
        'redirect_uri'  => $cfg['redirect_uri'],
    ]
);

$data = json_decode($tokenRes['body'], true);
if (empty($data['access_token'])) {
    die('Failed to get access token from GitHub');
}

$accessToken = $data['access_token'];

/* user profile */
$userRes = http_request(
    $cfg['user_url'],
    'GET',
    [
        'Authorization: Bearer ' . $accessToken,
        'User-Agent: OAuth Demo',
        'Accept: application/vnd.github+json',
    ]
);
$user = json_decode($userRes['body'], true);

/* primary email (ถ้าไม่ได้ให้ public email ใน profile) */
$email = $user['email'] ?? null;
if (!$email) {
    $emailRes = http_request(
        'https://api.github.com/user/emails',
        'GET',
        [
            'Authorization: Bearer ' . $accessToken,
            'User-Agent: OAuth Demo',
            'Accept: application/vnd.github+json',
        ]
    );
    $emails = json_decode($emailRes['body'], true);
    if (is_array($emails)) {
        foreach ($emails as $em) {
            if (!empty($em['primary']) && !empty($em['verified'])) {
                $email = $em['email'];
                break;
            }
        }
    }
}

$providerId = $user['id'] ?? '';
$name       = $user['name'] ?: ($user['login'] ?? null);

if (!$providerId) {
    die('Failed to get GitHub user profile');
}

handle_social_login('github', (string)$providerId, $email, $name);
