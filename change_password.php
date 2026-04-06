<?php
include "../components/pdo.php";
include "../components/auth.php";
checkLogin();

$id = $_SESSION['user_id'];

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $stmt = $pdo->prepare("SELECT password_hash FROM users WHERE id=?");
    $stmt->execute([$id]);
    $user = $stmt->fetch();

    if(password_verify($_POST['current_password'],$user['password_hash'])){
        $newHash = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
        $pdo->prepare("UPDATE users SET password_hash=? WHERE id=?")
            ->execute([$newHash,$id]);

        echo "Password updated";
    } else {
        echo "Wrong current password";
    }
}
?>

<h2>Change Password</h2>
<form method="POST">
<input type="password" name="current_password" placeholder="Current Password" required><br><br>
<input type="password" name="new_password" placeholder="New Password" required><br><br>
<button>Change</button>
</form>