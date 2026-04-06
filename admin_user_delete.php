<?php
include "../components/pdo.php";
include "../components/auth.php";
requireAdmin();

if(!isset($_GET['id'])) exit;

$id = $_GET['id'];

if($id == $_SESSION['user_id']){
    die("You cannot delete your own account.");
}

$stmt = $pdo->prepare("DELETE FROM users WHERE id=?");
$stmt->execute([$id]);

header("Location: admin_users.php");
exit;