<?php
require_once 'google_config.php';

$params = [
    'response_type' => 'code',
    'client_id' => $client_id,
    'redirect_uri' => $redirect_uri,
    'scope' => 'email profile',
    'access_type' => 'online'
];

$login_url = $google_oauth_authorize_url . '?' . http_build_query($params);

header('Location: ' . $login_url);
exit();
?>
