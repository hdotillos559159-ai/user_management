<?php
include "../components/pdo.php";
include "../components/auth.php";
checkLogin();

$id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$id]);
$user = $stmt->fetch();
?>

<h2>My Profile</h2>
<p>Username: <?= $user['username'] ?></p>
<p>Email: <?= $user['email'] ?></p>
<p>Role: <?= $user['role'] ?></p>

<a href="change_password.php">Change Password</a> |
<a href="logout.php">Logout</a>