<?php
require __DIR__ . '/vendor/autoload.php';
$client = new Google_Client();
$client->setClientId('304931772153-md2r9p5dhqsukslmfdjdecde6k443804.apps.googleusercontent.com');
$client->setClientSecret('client status');
$client->setRedirectUri('http://localhost/php-email-auth/oauth2callback.php');
$client->addScope('email');
$client->addScope('profile');

echo $client->createAuthUrl();
