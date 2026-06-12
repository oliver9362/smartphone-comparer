<?php
//----INCLUDE APIS------------------------------------
include("api/api.inc.php");

//----BUSINESS LOGIC---------------------------------
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    appGoToHome();
    exit;
}

$username = $_POST["username"] ?? "";
$password = $_POST["password"] ?? "";

$userdata = "data/json/users.json";
$users = json_decode(file_get_contents($userdata), true);

$authenticate = false;

foreach ($users as $user) {
    if ($user["username"] === $username && password_verify($password, $user["password"])) {
        $authenticate = true;
        break;
    }
}

if ($authenticate === true) {
    $_SESSION["myuser"] = $username;
    header("Location: index.php");
    exit;
} else {
    appGoToError();
    exit;
}
?>
