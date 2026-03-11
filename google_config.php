<?php
// Start Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Credentials
$client_id = trim('81076484472-7hp3mofedqdj6aprk9ed9jkgn8urdrun.apps.googleusercontent.com');
$client_secret = trim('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');
$redirect_uri = 'https://laryoh.com/google_callback.php'; 

// Google OAuth Endpoints
$google_oauth_authorize_url = 'https://accounts.google.com/o/oauth2/auth';
$google_oauth_token_url = 'https://oauth2.googleapis.com/token';
$google_oauth_userinfo_url = 'https://www.googleapis.com/oauth2/v1/userinfo';
?>
