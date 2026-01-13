<?php 
include("conn.php");

session_start();


if(isset($_POST['submit'])){




    $sql = "select * from user where username = :username and password = :password";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':username' => $_POST['username'],
        ':password' => $_POST['password'],
    ]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if($stmt->rowCount()===0){
        echo "
        <script>
        alert('Sai tai khoan hoac mat khau');
        
        </script>";
    }
    else{
        $_SESSION['username'] = $row['username'];
        $_SESSION['tendaydu'] = $row['tendaydu'];
        $_SESSION['quyenhan'] = $row['quyenhan'];
        
        if((int)$_SESSION['quyenhan'] == 0){
            header("Location: index.php");
        }else{
            header("Location: user.php");
        }
    }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div>
        <h1> Dang Nhap</h1>
        <form method="post">
            <label>Username</label>
            <input type="text" name="username" required>
            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit" name="submit">Login</button>

            <a href = "forgotpw.php">Quen mat khau?</a>
        </form>
    </div>
</body>
</html>