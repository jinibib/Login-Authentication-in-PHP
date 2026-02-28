<?php
require_once __DIR__ . '/../models/User.php';
if (session_status() === PHP_SESSION_NONE) session_start();
class AuthController {
 private $userModel;
 public function __construct($conn) {
 $this->userModel = new User($conn);
 }
 public function register($email, $password) {
 return $this->userModel->register($email, $password);
 }
 public function verify($code) {
     // return true on success, false on failure; caller will handle messaging/redirect
     return $this->userModel->verify($code) === true;
 }
 public function login($email, $password) {
     $result = $this->userModel->login($email, $password);
     if (is_array($result)) {
         $_SESSION['user'] = $result; // store full user data for later use in views
         return true; // indicate success
     }
     return $result; // return error message
 }
 public function logout() {
     // set a flash message but keep session alive long enough to deliver it
     if (session_status() === PHP_SESSION_NONE) session_start();
     $_SESSION['message'] = "You have been logged out.";
     // remove only the user data, not the whole session
     unset($_SESSION['user']);
     header("Location: index.php?action=login");
     exit();
 }
}
?>