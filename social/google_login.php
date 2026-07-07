<?php
// social/google_login.php
require_once __DIR__ . '/common.php';

$cfg    = $configs['google'];
$state  = oauth_generate_state('google');

$params = [
    'response_type' => 'code',
    'client_id'     => $cfg['client_id'],
    'redirect_uri'  => $cfg['redirect_uri'],
    'scope'         => $cfg['scope'],
    'state'         => $state,
    'access_type'   => 'offline',
    'prompt'        => 'select_account',
];

$authUrl = $cfg['auth_url'] . '?' . http_build_query($params);
header('Location: ' . $authUrl);
exit;
