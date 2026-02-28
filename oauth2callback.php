<?php
session_start();
require 'vendor/autoload.php';
require_once 'config/db.php';  // make $conn available for user storage


$client = new Google_Client();
$client->setClientId('304931772153-md2r9p5dhqsukslmfdjdecde6k443804.apps.googleusercontent.com');
$client->setClientSecret('client status');
$client->setRedirectUri('http://localhost/php-email-auth/oauth2callback.php');
$client->addScope("email");
$client->addScope("profile");

if (isset($_GET['code'])) {

    // exchange auth code for access token using v1 client method
    $client->authenticate($_GET['code']);
    // getAccessToken may return a JSON string or an array depending on internals
    $token = $client->getAccessToken();

    // normalize token to array for error checking
    if (is_string($token)) {
        $tokenArr = json_decode($token, true);
    } else {
        $tokenArr = $token;
    }

    if ($tokenArr && !isset($tokenArr['error'])) {

        // ensure client has the token (pass as JSON string if needed)
        if (is_array($tokenArr)) {
            $client->setAccessToken(json_encode($tokenArr));
        } else {
            $client->setAccessToken($token);
        }

        $google_oauth = new Google_Service_Oauth2($client);
        $google_account_info = $google_oauth->userinfo->get();

        $_SESSION['email'] = $google_account_info->email;
        $_SESSION['name']  = $google_account_info->name;

        // ensure user exists in our database (insert if new) and load record
        $email = $conn->real_escape_string($google_account_info->email);
        $name  = $conn->real_escape_string($google_account_info->name);
        // check for existing user
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result && $result->num_rows === 0) {
            $stmt->close();
            // create a new record; mark as verified since Google already authenticated
            $insert = $conn->prepare("INSERT INTO users (email, name, is_verified) VALUES (?, ?, 1)");
            $insert->bind_param("ss", $email, $name);
            $insert->execute();
            $insertId = $insert->insert_id;
            $insert->close();
            // build session user array
            $_SESSION['user'] = ['id'=>$insertId,'email'=>$google_account_info->email,'name'=>$google_account_info->name,'is_verified'=>1];
        } else {
            // existing user: update name if necessary and set session
            $user = $result->fetch_assoc();
            $stmt->close();
            if ($user['name'] !== $google_account_info->name) {
                $upd = $conn->prepare("UPDATE users SET name = ? WHERE email = ?");
                $upd->bind_param("ss", $name, $email);
                $upd->execute();
                $upd->close();
            }
            $_SESSION['user'] = $user;
        }

        header('Location: index.php?action=home');
        exit();

    } else {
        echo "Error logging in with Google.";
    }

} else {
    header('Location: index.php');
    exit();
}
