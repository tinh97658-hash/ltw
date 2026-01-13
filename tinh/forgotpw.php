<?php 
include("conn.php");

if(isset($_POST['submit'])){

    $sql = "select * from user where username = :username and tendaydu = :tendaydu";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':username' => $_POST['username'],
        ':tendaydu' => $_POST['tendaydu'],
    ]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if($stmt->rowCount()==0){
        echo "
        <script>
        alert('Sai thong tin dang nhap');
        
        </script>";
    }
    else{
        $pw = $_POST['pw'];
        $repw = $_POST['repw'];
        if($pw == $repw){
            $sql1 = "update user set password = :password where username = :username";
            $stmt1 = $conn->prepare($sql1);
            $stmt1->execute([
                ':password' => $pw,
                ':username' => $_POST['username'],
            ]);
            echo"
            <script>
            alert('Doi mat khau thanh cong');
            window.location.href='login.php';
            </script>";
        }else{
             echo"
            <script>
            alert('Mat khau nhap lai khong khop');
            </script>";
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
            <label>Ten day du</label>
            <input type="text" name="tendaydu" required>
            <label>Password</label>
            <input type="password" name="pw" required>
            <label>Repeat Password</label>
            <input type="password" name="repw" required>

            <button type="submit" name="submit">Doi mat khau</button>

    
        </form>
    </div>
</body>
</html>