<?php
include("conn.php");
session_start();
if(isset($_POST['submit'])){

    $sql = "select * from user where username = :username and tendaydu = :tendaydu";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':username' =>$_POST['username'],
        ':tendaydu' =>$_POST['tendaydu'],
    ]);
    if($stmt->rowCount()>0){
        $pw = $_POST['pw'];
        $repw = $_POST['repw'];
        if($pw == $repw){
            $sql1 = "update user set password= :pw where username = :username";
            $stmt1 = $conn->prepare($sql1);
            $stmt1->execute([
                ':pw' =>$_POST['pw'],
        ':username' =>$_POST['username'],
        
            ]);
        echo "
        <script>
            alert('Doi mk thanh cong');
            window.location.href='login.php';
        </script>
        ";
        }
        else{
            echo "
        <script>
            alert('mat khau khong khop');
        </script>
        ";
        }
    }else{
        echo "
        <script>
            alert('Sai thong tin');
        </script>
        ";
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
        <h1>Quen mat khau</h1>
        <form method="post" >
            <label>Username</label>
            <input type="text" name="username" required>
            <label>Ten day du</label>
            <input type="text" name="tendaydu" required>
            <label>Password</label>
            <input type="password" name="pw" required>
            <label>Repeat pw</label>
            <input type="password" name="repw" required>
            <button type="submit" name="submit">Doi mat khau</button>
            </form>
    </div>
</body>
</html>