<?php
require_once 'google_config.php';
require_once 'db.php';

if (isset($_GET['code'])) {
    // 1. Exchange Code for Access Token
    $params = [
        'code' => $_GET['code'],
        'client_id' => $client_id,
        'client_secret' => $client_secret,
        'redirect_uri' => $redirect_uri,
        'grant_type' => 'authorization_code'
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $google_oauth_token_url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    // SSL Verification (Disable only if local dev environment setup is broken, but risky for prod)
    // curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($http_code != 200) {
        die('Error fetching text: ' . $response);
    }

    $token_data = json_decode($response, true);
    
    if (!isset($token_data['access_token'])) {
        die('Error: Access token not found in response.');
    }

    $access_token = $token_data['access_token'];

    // 2. Get User Profile Info
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $google_oauth_userinfo_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $access_token]);
    $user_response = curl_exec($ch);
    curl_close($ch);

    $user_info = json_decode($user_response, true);

    if (isset($user_info['error'])) {
        die('Error fetching user info: ' . $user_info['error']['message']);
    }

    // Process Login/Signup
    $email = $conn->real_escape_string($user_info['email']);
    $name = $conn->real_escape_string($user_info['name']);
    $google_id = $conn->real_escape_string($user_info['id']);
    
    // Check if user exists by google_id
    $stmt = $conn->prepare("SELECT * FROM users WHERE google_id = ?");
    $stmt->bind_param("s", $google_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user) {
        // User exists via Google Login -> Login
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        header("Location: index.php");
        exit();
    } else {
        // Check if email exists (Link account)
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user_by_email = $result->fetch_assoc();

        if ($user_by_email) {
            // Link Google ID
            $update = $conn->prepare("UPDATE users SET google_id = ? WHERE id = ?");
            $update->bind_param("si", $google_id, $user_by_email['id']);
            $update->execute();

            $_SESSION['user_id'] = $user_by_email['id'];
            $_SESSION['user_name'] = $user_by_email['name'];
            $_SESSION['user_email'] = $user_by_email['email'];
            header("Location: index.php");
            exit();
        } else {
            // New User -> Create Account
            $random_password = password_hash(bin2hex(random_bytes(10)), PASSWORD_DEFAULT);
                
            $insert = $conn->prepare("INSERT INTO users (name, email, password, google_id, created_at) VALUES (?, ?, ?, ?, NOW())");
            $insert->bind_param("ssss", $name, $email, $random_password, $google_id);
                
            if ($insert->execute()) {
                $_SESSION['user_id'] = $insert->insert_id;
                $_SESSION['user_name'] = $name;
                $_SESSION['user_email'] = $email;
                header("Location: index.php");
                exit();
            } else {
                die("Error creating account: " . $conn->error);
            }
        }
    }

} else {
    // If visited directly without code
    header("Location: user/login.php");
    exit();
}
?>
