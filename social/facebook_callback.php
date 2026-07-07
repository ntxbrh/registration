<?php
// social/facebook_callback.php
require_once __DIR__ . '/common.php';

$cfg = $configs['facebook'];

if (!isset($_GET['code']) || !oauth_validate_state('facebook', $_GET['state'] ?? null)) {
    die('Invalid state or missing code');
}

$code = $_GET['code'];

$tokenRes = http_request(
    $cfg['token_url'],
    'GET',
    [],
    [
        'client_id'     => $cfg['client_id'],
        'client_secret' => $cfg['client_secret'],
        'redirect_uri'  => $cfg['redirect_uri'],
        'code'          => $code,
    ]
);

$data = json_decode($tokenRes['body'], true);
if (empty($data['access_token'])) {
    die('Failed to get access token from Facebook');
}

$accessToken = $data['access_token'];

$userRes = http_request(
    $cfg['user_url'],
    'GET',
    ['Authorization: Bearer ' . $accessToken]
);

$user = json_decode($userRes['body'], true);

$providerId = $user['id']   ?? '';
$name       = $user['name'] ?? null;
$email      = $user['email'] ?? null;

if (!$providerId) {
    die('Failed to get Facebook user profile');
}

handle_social_login('facebook', $providerId, $email, $name);
