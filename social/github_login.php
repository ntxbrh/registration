<?php
// social/github_login.php
require_once __DIR__ . '/common.php';

$cfg   = $configs['github'];
$state = oauth_generate_state('github');

$params = [
    'client_id'    => $cfg['client_id'],
    'redirect_uri' => $cfg['redirect_uri'],
    'scope'        => $cfg['scope'],
    'state'        => $state,
];

header('Location: ' . $cfg['auth_url'] . '?' . http_build_query($params));
exit;
