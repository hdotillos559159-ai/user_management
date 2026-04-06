<?php
include "../../components/pdo.php";
include "../../components/auth.php";
checkLogin();
requireAdmin();

$users = $pdo->query("SELECT * FROM users")->fetchAll();
?>

<h2>All Users</h2>
<a href="admin_user_create.php">Add User</a> |
<a href="../logout.php">Logout</a>

<table border="1">
<tr>
<th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Action</th>
</tr>

<?php foreach($users as $u): ?>
<tr>
<td><?= $u['id'] ?></td>
<td><?= $u['username'] ?></td>
<td><?= $u['email'] ?></td>
<td><?= $u['role'] ?></td>
<td>
<a href="admin_user_edit.php?id=<?= $u['id'] ?>">Edit</a> |
<a href="admin_user_delete.php?id=<?= $u['id'] ?>">Delete</a>
</td>
</tr>
<?php endforeach; ?>
</table>