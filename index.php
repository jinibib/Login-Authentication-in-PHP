<?php
session_start();
require_once 'config/db.php';
require_once 'controllers/AuthController.php';
require 'vendor/autoload.php';

$auth = new AuthController($conn);
$action = $_GET['action'] ?? 'login';

// Google OAuth Configuration
$client = new Google_Client();
$client->setClientId('304931772153-md2r9p5dhqsukslmfdjdecde6k443804.apps.googleusercontent.com');
$client->setClientSecret('client status');
$client->setRedirectUri('http://localhost/php-email-auth/oauth2callback.php');
$client->addScope("email");
$client->addScope("profile");

$login_url = $client->createAuthUrl();

switch ($action) {
 case 'register':
     if ($_SERVER['REQUEST_METHOD'] === 'POST') {
         $result = $auth->register($_POST['email'], $_POST['password']);
        if ($result === true) {
            // registration succeeded (message set inside register()), redirect to verification page
            header('Location: index.php?action=verify');
            exit();
        }
         $message = $result; // error message
     }
     include 'views/register.php';
     break;
 case 'verify':
     if ($_SERVER['REQUEST_METHOD'] === 'POST') {
         $code = $_POST['code'] ?? '';
     } else {
         $code = $_GET['code'] ?? '';
     }
     $success = $auth->verify($code);
     if ($success) {
        // on successful verification, load the user and set session to log them in
        $stmt = $conn->prepare("SELECT * FROM users WHERE verification_code = ?");
        $stmt->bind_param("s", $code);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res && $res->num_rows === 1) {
            $user = $res->fetch_assoc();
            $_SESSION['user'] = $user;
        }
        header('Location: index.php?action=home');
        exit();
     }
     // failed; show verify page with error
     $verified = false;
     $message = "Verification failed. Please check your code and try again.";
     include 'views/verify.php';
     break;
 case 'login':
     // pull any flash message from session before processing form
     if (isset($_SESSION['message'])) {
         $message = $_SESSION['message'];
         unset($_SESSION['message']);
     }
     // ensure the flag is always defined for the view
     $loginSuccess = false;
     if ($_SERVER['REQUEST_METHOD'] === 'POST') {
         $result = $auth->login($_POST['email'], $_POST['password']);
         if ($result === true) {
             // successful login: show success message, trigger JS redirect
             $message = "Login successful.";
             $loginSuccess = true;
         } else {
             $message = $result;
         }
     }
     include 'views/login.php';
     break;
 case 'home':
 if (!isset($_SESSION['user']) && !isset($_SESSION['email'])) {
 header("Location: index.php?action=login");
 }
 include 'views/home.php';
 break;
 case 'logout':
 $auth->logout();
 break;
}

