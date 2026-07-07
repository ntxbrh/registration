<?php
// social/google_callback.php
require_once __DIR__ . '/common.php';

$cfg = $configs['google'];

if (!isset($_GET['code']) || !oauth_validate_state('google', $_GET['state'] ?? null)) {
    die('Invalid state or missing code');
}

$code = $_GET['code'];

$tokenRes = http_request(
    $cfg['token_url'],
    'POST',
    ['Content-Type: application/x-www-form-urlencoded'],
    [
        'code'          => $code,
        'client_id'     => $cfg['client_id'],
        'client_secret' => $cfg['client_secret'],
        'redirect_uri'  => $cfg['redirect_uri'],
        'grant_type'    => 'authorization_code',
    ]
);

$data = json_decode($tokenRes['body'], true);
if (empty($data['access_token'])) {
    die('Failed to get access token from Google');
}

$accessToken = $data['access_token'];

$userRes = http_request(
    $cfg['user_url'],
    'GET',
    ['Authorization: Bearer ' . $accessToken]
);

$user = json_decode($userRes['body'], true);

$providerId = $user['sub'] ?? ($user['id'] ?? '');
$email      = $user['email'] ?? null;
$name       = $user['name'] ?? (($user['given_name'] ?? '') . ' ' . ($user['family_name'] ?? ''));

if (!$providerId) {
    die('Failed to get Google user profile');
}

handle_social_login('google', $providerId, $email, $name);
