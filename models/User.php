<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/mail.php';

// use Composer's autoloader for PHPMailer
require __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
class User {
 private $conn;
 public function __construct($conn) {
 $this->conn = $conn;
 }

 /* REGISTER USER */
 public function register($email, $password) {
     // bring mail config variables from the global scope into this method
     global $mailHost, $mailUsername, $mailPassword, $mailSMTPSecure, $mailPort, $mailFrom, $mailFromName, $mailSMTPDebug;

     // check if email already exists
     $stmt = $this->conn->prepare("SELECT id FROM users WHERE email = ?");
     $stmt->bind_param("s", $email);
     $stmt->execute();
     $stmt->store_result();
     if ($stmt->num_rows > 0) {
         $stmt->close();
         return "Email already registered!";
     }
     $stmt->close();

     // hash password and create verification code
     $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
     // use a simple 6-digit numeric code so it can be typed manually
     $verificationCode = strval(random_int(100000, 999999));

     // insert user record
     $stmt = $this->conn->prepare(
         "INSERT INTO users (email, password, verification_code, is_verified) VALUES (?, ?, ?, 0)"
     );
     $stmt->bind_param("sss", $email, $hashedPassword, $verificationCode);
     if (!$stmt->execute()) {
         $stmt->close();
         return "Registration failed.";
     }
     $stmt->close();

     // attempt to send verification email
     if (session_status() === PHP_SESSION_NONE) session_start();
     $mail = new PHPMailer(true);
     try {
        if (isset($mailSMTPDebug)) {
            $mail->SMTPDebug = (int) $mailSMTPDebug;
        }
        $mail->isSMTP();
        $mail->Host       = $mailHost;
        $mail->SMTPAuth   = true;
        $mail->Username   = $mailUsername;
        // remove any accidental spaces the user may have included in the app password
        $mail->Password   = isset($mailPassword) ? str_replace(' ', '', $mailPassword) : '';
        $mail->SMTPSecure = $mailSMTPSecure;
        $mail->Port       = $mailPort;
        $mail->setFrom($mailFrom, $mailFromName);
        $mail->addAddress($email);
        $verificationLink = "http://localhost/php-email-auth/index.php?action=verify&code=$verificationCode";
        $mail->isHTML(true);
        $mail->Subject = 'Verify Your Email';
        $mail->Body = "
            <h3>Email Verification</h3>
            <p>Your verification code is <strong>$verificationCode</strong></p>
            <p>Click below to verify your account automatically:</p>
            <a href='$verificationLink'>Verify Account</a>
        ";
        $mail->send();
        $_SESSION['message'] = "Registration successful. A verification email with a 6‑digit code has been sent to $email.";
        return true;
    } catch (Exception $e) {
        $_SESSION['message'] = "Registration succeeded but failed to send verification mail: {$mail->ErrorInfo}. Please check your SMTP settings and try resending the verification email.";
        return "Registration succeeded but failed to send verification mail: {$mail->ErrorInfo}";
    }
 }

 /* VERIFY ACCOUNT */
 public function verify($code) {
 $stmt = $this->conn->prepare(
 "UPDATE users SET is_verified = 1 WHERE verification_code = ?"
 );
 $stmt->bind_param("s", $code);
 if ($stmt->execute() && $stmt->affected_rows > 0) {
 return true;
 }
 return false;
 }

 /* LOGIN USER */
 public function login($email, $password) {
 $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = ?");
 $stmt->bind_param("s", $email);
 $stmt->execute();
 $result = $stmt->get_result();
 if ($result->num_rows === 1) {
 $user = $result->fetch_assoc();
 if (password_verify($password, $user['password'])) {
 if ($user['is_verified'] == 1) {
 return $user;
 } else {
return "Please verify your email first.";
 }
 } else {
 return "Incorrect password.";
 }
 }
 return "Email not found.";
 }
}
?>