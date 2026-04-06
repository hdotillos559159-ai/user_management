<?php
include "../components/pdo.php";
include "../components/auth.php";
requireAdmin();

if(!isset($_GET['id'])) exit;

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$id]);
$user = $stmt->fetch();

if(!$user) exit;

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $stmt = $pdo->prepare("UPDATE users SET
    email=?, role=?, firstname=?, lastname=?, gender=?, nationality=?, contact_number=?
    WHERE id=?");

    $stmt->execute([
        $_POST['email'],
        $_POST['role'],
        $_POST['firstname'],
        $_POST['lastname'],
        $_POST['gender'],
        $_POST['nationality'],
        $_POST['contact_number'],
        $id
    ]);

    header("Location: admin_users.php");
    exit;
}
?>

<h2>Edit User</h2>

<form method="POST">
<input name="email" value="<?= $user['email'] ?>"><br><br>

<select name="role">
<option value="admin" <?= $user['role']=="admin"?"selected":"" ?>>Admin</option>
<option value="user" <?= $user['role']=="user"?"selected":"" ?>>User</option>
</select><br><br>

<select name="gender">
<option value="male" <?= $user['gender']=="male"?"selected":"" ?>>Male</option>
<option value="female" <?= $user['gender']=="female"?"selected":"" ?>>Female</option>
<option value="other" <?= $user['gender']=="other"?"selected":"" ?>>Other</option>
</select><br><br>

<input name="firstname" value="<?= $user['firstname'] ?>"><br><br>
<input name="lastname" value="<?= $user['lastname'] ?>"><br><br>
<input name="nationality" value="<?= $user['nationality'] ?>"><br><br>
<input name="contact_number" value="<?= $user['contact_number'] ?>"><br><br>

<button>Update</button>
</form>