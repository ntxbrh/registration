<?php
// social/facebook_login.php
require_once __DIR__ . '/common.php';

$cfg   = $configs['facebook'];
$state = oauth_generate_state('facebook');

$params = [
    'client_id'     => $cfg['client_id'],
    'redirect_uri'  => $cfg['redirect_uri'],
    'response_type' => 'code',
    'scope'         => $cfg['scope'],
    'state'         => $state,
];

header('Location: ' . $cfg['auth_url'] . '?' . http_build_query($params));
exit;
