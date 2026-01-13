<?php
include("conn.php");
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

 if(isset($_POST['submit'])){

$ha = '';
if(isset($_FILES['ha']['name'])){
    $ha= $_FILES['ha']['name'];
    move_uploaded_file($_FILES['ha']['tmp_name'], 'uploads/'.$ha);

}


    $sql = "insert into nhansu values(:id, :pb, :tt, :tdkt, :ht, :sdt, :email, :ha )";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':id' => $_POST['id'],
        ':pb' => $_POST['pb'],
        ':tt' => $_POST['tt'],
        ':tdkt' => $_POST['tdkt'],
        ':ht' => $_POST['ht'],
        ':sdt' => $_POST['sdt'],
        ':email' => $_POST['email'],
        ':ha' => $ha,
    ]);

    if($stmt->rowCount() >0){
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        header("Location: index.php");
    }

 }

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm nhân sự</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div>
        <form method="post" enctype="multipart/form-data">
            <h1>Them nhan su moi</h1>
            <label>Id</label>
            <input type="text" name = "id" required>
            <label>Phong ban</label>
            <input type="text" name="pb" required>
            <label>Trang thai</label>
            <input type="text" name = "tt" required>
            <label>Trinh do ki thuat</label>
            <input type="text" name="tdkt" required>
            <label>Ho va Ten</label>
            <input type="text" name = "ht" required>
            <label>So dien thoai</label>
            <input type="text" name="sdt" required>
            <label>Email</label>
            <input type="text" name = "email" required>
            <label>Hinh anh</label>
            <input type="file" name="ha">

            <button type="submit" name="submit">Them</button>
            </form>
    </div>
</body>
</html>