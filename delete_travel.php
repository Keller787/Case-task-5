<?php
require_once 'config.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$travel_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($travel_id) {
    $query = "DELETE FROM travels WHERE id = $travel_id AND user_id = $user_id";
    mysqli_query($link, $query);
}

header('Location: profile.php');
exit;
?>