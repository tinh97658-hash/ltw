<?php
include("conn.php");
session_start();
 if(isset($_POST['username']) && isset($_POST['password'])){
    $sql = "select * from user where username = :username and password = :password ";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':username' => $_POST['username'],
        ':password' => $_POST['password'],
    ]);

    if($stmt->rowCount() >0){
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        $_SESSION['username'] = $row['username'];
        $_SESSION['tendaydu'] = $row['tendaydu'];
        $_SESSION['quyen'] = $row['quyenhan'];
        if((int)$_SESSION['quyen'] == 1){
            header("Location: index.php");
        } else {
            header("Location: user.php");
        }
        
    }
    else{
        echo "<script>alert('Sai tai khoan hoac mat khau');</script>";
    }

 }

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div>
        <form method="post">
            <h1>Dang nhap</h1>
            <label>Username</label>
            <input type="text" name = "username" required>
            <label>Password</label>
            <input type="password" name="password" required>
            <button type="submit" name="submit">Dang nhap</button>
            <a href = "forgotpw.php">Quen mật khẩu?</a>
            </form>
    </div>
</body>
</html>