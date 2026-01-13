<?php
include("conn.php");
session_start();
if(isset($_POST['submit'])){
    $sql = "select * from user where username = :username and tendaydu = :tendaydu";
    $stmt =$conn->prepare($sql);
    $stmt->execute([
        ':username' => $_POST['username'],
        ':tendaydu' =>$_POST['tendaydu']
    ]);
    if($stmt->rowCount()> 0){
        $pw = $_POST['password'];
        $repw = $_POST['repw'];
        if($repw == $pw){
            $sql1 = "update user set password = :password where username = :username";
            $stmt1 = $conn->prepare($sql1);
            $stmt1->execute([
                ':password' => $pw,
                ':username' => $_POST['username']
            ]);
            if($stmt1->rowCount()>0){
                echo "<script>alert('Đổi mật khẩu thành công'); window.location.href='login.php';</script>";
            }
    }
    else{
        echo "<script>alert('Mật khẩu nhập lại không khớp');</script>";
    }
}else{
    echo "<script>alert('Sai thong tin');</script>";
}
}

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quên mật khẩu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div>
        <form method="post">
            <h1>Quên mật khẩu</h1>
            <label>Username</label>
            <input type="text" name = "username" required>
            <label>Tên đầy đủ</label>
            <input type="text" name = "tendaydu" required>
            <label>Password</label>
            <input type="password" name="password" required>
            <label>Nhập lại password</label>
            <input type="password" name="repw" required>
            <button type="submit" name="submit">Lấy lại mật khẩu</button>
            </form>
    </div>
</body>
</html>