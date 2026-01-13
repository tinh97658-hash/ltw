<?php 
include("conn.php");
session_start();

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}


if(isset($_POST['submit'])){

$ha = '';
if(isset($_FILES['hinhanh']['name'])){
    $ha = $_FILES['hinhanh']['name'];
    move_uploaded_file($_FILES['hinhanh']['tmp_name'], 'uploads/'.$ha);
}



    $sql = "insert into phieumuon values (:id, :nv_id, :dg_id, :ngay, :gc, :tt, :ha)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':id' => $_POST['id'],
        ':nv_id' => $_POST['nv_id'],
        ':dg_id' => $_POST['dg_id'],
        ':ngay' => $_POST['ngaylapphieu'],
        ':gc' => $_POST['ghichu'],
        ':tt' => $_POST['trangthai'],
        ':ha' => $ha

    ]);
    if($stmt->rowCount()>0){
        echo "
        <script>
        alert('Them thanh cong');
        window.location.href='index.php';
        </script>";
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
    <button class = "back" onclick="location.href='index.php'">< Back</button>
    <div>
        <form method="post" enctype="multipart/form-data">
            <label>Nhap Id</label>
            <input type="text" name="id" required>
            <label>Nhap ma nhan vien</label>
            <input type="text" name="nv_id" required>
            <label>Nhap Ma doc gia</label>
            <input type="text" name="dg_id" required>
            <label>Nhap Ngay lap phieu</label>
            <input type="datetime-local" name="ngaylapphieu" required>
            <label>Nhap ghi chu</label>
            <textarea rows="5" name="ghichu"></textarea>
            <label>Nhap trang thai</label>
            <input type="text" name="trangthai" required>
            <label>Hinh anh</label>
            <input type="file" name="hinhanh">
            <button type="submit" name="submit">Them</button>


        </form>
    </div>
</body>
</html>