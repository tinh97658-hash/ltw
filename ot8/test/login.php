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
    
    if($stmt->rowCount() > 0){
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $_SESSION['username'] = $row['username'];
        $_SESSION['tendaydu'] = $row['tendaydu'];
        $_SESSION['quyen'] = $row['quyen'];
        header("Location: index.php");
    } else {
        $error = "Sai username hoac password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dang nhap</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <form method="post">
        <h1>Dang nhap</h1>
        <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
        <label>Username</label>
        <input type="text" name="username" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <button type="submit" name="submit">Dang nhap</button>
    </form>
</body>
</html>
