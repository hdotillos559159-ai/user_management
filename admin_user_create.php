<?php
include "../components/pdo.php";
include "../components/auth.php";
requireAdmin();

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users
    (username,email,password_hash,role,firstname,lastname,gender,nationality,contact_number)
    VALUES (?,?,?,?,?,?,?,?,?)");

    $stmt->execute([
        $_POST['username'],
        $_POST['email'],
        $hash,
        "user",
        $_POST['firstname'],
        $_POST['lastname'],
        $_POST['gender'],
        $_POST['nationality'],
        $_POST['contact_number']
    ]);

    header("Location: admin_users.php");
    exit;
}
?>

<h2>Create User</h2>

<form method="POST">
<input name="username" placeholder="Username" required><br><br>
<input name="email" placeholder="Email" required><br><br>
<input type="password" name="password" placeholder="Password" required><br><br>

<select name="gender">
<option value="male">Male</option>
<option value="female">Female</option>
<option value="other">Other</option>
</select><br><br>

<input name="firstname" placeholder="First Name" required><br><br>
<input name="lastname" placeholder="Last Name" required><br><br>
<input name="nationality" placeholder="Nationality"><br><br>
<input name="contact_number" placeholder="Contact Number"><br><br>

<button>Create</button>
</form>