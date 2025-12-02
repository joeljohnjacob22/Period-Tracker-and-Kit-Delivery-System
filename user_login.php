<?php
require_once __DIR__ . '/init.php';
// init.php starts session and autoloads classes

// route POST to controller
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"] ?? '');
    $password = trim($_POST["password"] ?? '');

    $controller = new UserController();
    $res = $controller->login($email, $password);
    echo $res['message'];
}
?>
