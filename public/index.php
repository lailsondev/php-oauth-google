<?php
session_start();

use app\library\Authenticate;
use app\library\GoogleClient;

require '../vendor/autoload.php';

$googleClient = new GoogleClient;
$googleClient->init();
$authenticate = new Authenticate;

if ($googleClient->authorized()) {
    $authenticate->authGoogle($googleClient->getData());
}

if (isset($_GET['logout'])) {
    $authenticate->logout();
}

$authUrl = $googleClient->genereateAuthLink();
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    Olá,
    <?php if (isset($_SESSION['user'], $_SESSION['auth'])):
        echo $_SESSION['user']->firstName . ' ' . $_SESSION['user']->lastName;
    ?>
    <a href="?logout=true">Logout</a>
    <?php else: ?>
        Visitante
    <?php endif; ?>

    <form action="">
        <input type="text" name="email" placeholder="email">
        <input type="password" name="password" placeholder="password">
        <button type="submit">Logar</button>
        <a href="<?php echo $authUrl ?>">Logar com Google</a>
</form>

</body>
</html>
