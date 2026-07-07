<?php
// social/linkedin_callback.php
require_once __DIR__ . '/common.php';

$cfg = $configs['linkedin'];

if (!isset($_GET['code']) || !oauth_validate_state('linkedin', $_GET['state'] ?? null)) {
    die('Invalid state or missing code');
}

$code = $_GET['code'];

/* exchange code → access_token */
$tokenRes = http_request(
    $cfg['token_url'],
    'POST',
    ['Content-Type: application/x-www-form-urlencoded'],
    [
        'grant_type'    => 'authorization_code',
        'code'          => $code,
        'redirect_uri'  => $cfg['redirect_uri'],
        'client_id'     => $cfg['client_id'],
        'client_secret' => $cfg['client_secret'],
    ]
);

$data = json_decode($tokenRes['body'], true);
if (empty($data['access_token'])) {
    die('Failed to get access token from LinkedIn');
}

$accessToken = $data['access_token'];

/* user basic profile */
$meRes = http_request(
    $cfg['me_url'],
    'GET',
    ['Authorization: Bearer ' . $accessToken, 'X-RestLi-Protocol-Version: 2.0.0']
);
$me = json_decode($meRes['body'], true);

/* email */
$emailRes = http_request(
    $cfg['email_url'],
    'GET',
    ['Authorization: Bearer ' . $accessToken, 'X-RestLi-Protocol-Version: 2.0.0']
);
$emailData = json_decode($emailRes['body'], true);

$providerId = $me['id'] ?? '';
$firstName  = $me['localizedFirstName'] ?? '';
$lastName   = $me['localizedLastName'] ?? '';
$name       = trim($firstName . ' ' . $lastName);

$email = null;
if (!empty($emailData['elements'][0]['handle~']['emailAddress'])) {
    $email = $emailData['elements'][0]['handle~']['emailAddress'];
}

if (!$providerId) {
    die('Failed to get LinkedIn profile');
}

handle_social_login('linkedin', $providerId, $email, $name);
