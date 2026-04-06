<?php
session_start();

if(isset($_SESSION['user_id'])){
    if($_SESSION['role'] === 'admin'){
        header("Location: admin/admin_users.php");
    }else{
        header("Location: profile.php");
    }
}else{
    header("Location: login.php");
}
exit;
?>