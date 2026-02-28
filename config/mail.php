<?php
// config/mail.php
$mailHost       = 'smtp.gmail.com';
$mailUsername   = 'davedelacerna09@gmail.com';           // your full address
$mailPassword   = 'bfly kcde nyhy cvpo';      // <-- the app password Google gave you
$mailFrom       = 'davedelacerna09@gmail.com';
$mailFromName   = 'My App';
$mailPort       = 587;
$mailSMTPSecure = 'tls'; // or 'ssl' depending on provider

// Turn off PHPMailer debug for production; keep off unless troubleshooting
$mailSMTPDebug  = 2; // set to 2 temporarily to diagnose SMTP authentication issues
?>

