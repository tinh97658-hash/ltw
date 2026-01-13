<?php
include("conn.php");

if(isset($_POST['submit'])){
    $ha = '';
    if(isset($_FILES['hinhanh']['name']) && !empty($_FILES['hinhanh']['name'])){
        $ha = $_FILES['hinhanh']['name'];
        move_uploaded_file($_FILES['hinhanh']['tmp_name'], 'uploads/'.$ha);
    }

    $sql = "INSERT INTO khachhang (hoten, email, sodienthoai, diachi, ngaysinh, gioitinh, hinhanh) 
            VALUES (:hoten, :email, :sdt, :diachi, :ngaysinh, :gioitinh, :hinhanh)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':hoten' => $_POST['hoten'],
        ':email' => $_POST['email'],
        ':sdt' => $_POST['sodienthoai'],
        ':diachi' => $_POST['diachi'],
        ':ngaysinh' => $_POST['ngaysinh'],
        ':gioitinh' => $_POST['gioitinh'],
        ':hinhanh' => $ha
    ]);

    if($stmt->rowCount() > 0){
        echo "<script>
            alert('Them thanh cong!');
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
    <title>Them khach hang</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <form method="post" enctype="multipart/form-data">
        <h1>Them khach hang</h1>
        <label>Ho ten</label>
        <input type="text" name="hoten" required>
        <label>Email</label>
        <input type="email" name="email">
        <label>So dien thoai</label>
        <input type="text" name="sodienthoai">
        <label>Dia chi</label>
        <input type="text" name="diachi">
        <label>Ngay sinh</label>
        <input type="date" name="ngaysinh">
        <label>Gioi tinh</label>
        <select name="gioitinh">
            <option value="Nam">Nam</option>
            <option value="Nu">Nu</option>
        </select>
        <label>Hinh anh</label>
        <input type="file" name="hinhanh">
        <button type="submit" name="submit">Them</button>
        <button type="button" class="back" onclick="location.href='index.php'">Quay lai</button>
    </form>
</body>
</html>
