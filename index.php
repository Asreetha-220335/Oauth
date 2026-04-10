<?php
session_start();
require_once '../mongo_project/vendor/autoload.php';

$client = new Google_Client();
$client->setClientId('1040447039702-3i2bllgq28c808mtrrr37h49g1155uc7.apps.googleusercontent.com');
$client->setClientSecret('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');
$client->setRedirectUri('http://localhost/WEB/Auth/customer.php');

$client->addScope("email");
$client->addScope("profile");

$login_url = $client->createAuthUrl();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Support</title>
</head>
<body>
    <h2>Customer Support Page</h2>
    <?php if(isset($_SESSION['user_name'])): ?>

    <p><b>Welcome:</b> <?php echo $_SESSION['user_name']; ?></p>
    <p><b>Email:</b> <?php echo $_SESSION['user_email']; ?></p>

    <a href="logout.php">
        <button>Logout</button>
    </a>

<?php else: ?>
    <p>Please login to request a callback.</p>
    <a href="<?php echo $login_url; ?>">
        <button>Login with Google</button>
    </a>
<?php endif; ?>
</body>
</html>
