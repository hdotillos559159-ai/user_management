<?php
require_once "components/pdo.php";
session_start();

$error="";

if($_SERVER["REQUEST_METHOD"]=="POST"){

$login=$_POST['login'];
$password=$_POST['password'];

$stmt=$pdo->prepare("SELECT * FROM users WHERE username=? OR email=?");
$stmt->execute([$login,$login]);

$user=$stmt->fetch();

if($user && password_verify($password,$user['password_hash'])){

$_SESSION['user_id']=$user['id'];
$_SESSION['role']=$user['role'];
$_SESSION['firstname']=$user['firstname'];

if($user['role']=="admin"){
header("Location: admin_users.php");
}else{
header("Location: profile.php");
}
exit;

}else{
$error="Invalid login";
}
}
?>

<form method="POST">
<h2>Login</h2>

<input name="login" placeholder="username or email" required><br><br>

<input type="password" name="password" placeholder="password" required><br><br>

<button>Login</button>

<p style="color:red"><?= $error ?></p>

</form>