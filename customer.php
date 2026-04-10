<?php
session_start();
require_once '../mongo_project/vendor/autoload.php';

$client = new Google_Client();
$client->setClientId('1040447039702-3i2bllgq28c808mtrrr37h49g1155uc7.apps.googleusercontent.com');
$client->setClientSecret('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');
$client->setRedirectUri('http://localhost/WEB/Auth/customer.php');

if (isset($_GET['code'])) {

    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
    $client->setAccessToken($token);

    $oauth = new Google_Service_Oauth2($client);
    $user = $oauth->userinfo->get();

    $_SESSION['user_name'] = $user->name;
    $_SESSION['user_email'] = $user->email;

    header("Location: /WEB/Auth/index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Callback Page</title>
</head>
<body>
    <h2>Callback Page</h2>
    <p>Login Successful!</p>
    <p><b>Name:</b> <?php echo $user->name; ?></p>
    <p><b>Email:</b> <?php echo $user->email; ?></p>
    <p>Our team will contact you shortly.</p>
</body>
</html>

<?php

?>
