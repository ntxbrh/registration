<?php
// oauth_config.php
require_once __DIR__ . '/config.php';

return [
    'google' => [
        'client_id'     => 'YOUR_GOOGLE_CLIENT_ID',
        'client_secret' => 'YOUR_GOOGLE_CLIENT_SECRET',
        'redirect_uri'  => BASE_URL . '/social/google_callback.php',
        'auth_url'      => 'https://accounts.google.com/o/oauth2/v2/auth',
        'token_url'     => 'https://oauth2.googleapis.com/token',
        'user_url'      => 'https://www.googleapis.com/oauth2/v3/userinfo',
        'scope'         => 'openid email profile',
    ],

    'facebook' => [
        'client_id'     => 'YOUR_FACEBOOK_CLIENT_ID',
        'client_secret' => 'YOUR_FACEBOOK_CLIENT_SECRET',
        'redirect_uri'  => BASE_URL . '/social/facebook_callback.php',
        'auth_url'      => 'https://www.facebook.com/v18.0/dialog/oauth',
        'token_url'     => 'https://graph.facebook.com/v18.0/oauth/access_token',
        'user_url'      => 'https://graph.facebook.com/me?fields=id,name,email',
        'scope'         => 'email',
    ],

    'github' => [
        'client_id'     => 'YOUR_GITHUB_CLIENT_ID',
        'client_secret' => 'YOUR_GITHUB_CLIENT_SECRET',
        'redirect_uri'  => BASE_URL . '/social/github_callback.php',
        'auth_url'      => 'https://github.com/login/oauth/authorize',
        'token_url'     => 'https://github.com/login/oauth/access_token',
        'user_url'      => 'https://api.github.com/user',      // + /user/emails
        'scope'         => 'read:user user:email',
    ],

    'linkedin' => [
        'client_id'     => 'YOUR_LINKEDIN_CLIENT_ID',
        'client_secret' => 'YOUR_LINKEDIN_CLIENT_SECRET',
        'redirect_uri'  => BASE_URL . '/social/linkedin_callback.php',
        'auth_url'      => 'https://www.linkedin.com/oauth/v2/authorization',
        'token_url'     => 'https://www.linkedin.com/oauth/v2/accessToken',
        'me_url'        => 'https://api.linkedin.com/v2/me',
        'email_url'     => 'https://api.linkedin.com/v2/emailAddress?q=members&projection=(elements*(handle~))',
        'scope'         => 'openid profile email',
    ],
];
