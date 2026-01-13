<?php
include("conn.php");

if(isset($_POST['submit'])){
$ha = '';
if(isset($_FILES['hinhanh']['name'])){
    $ha = $_FILES['hinhanh']['name'];
    move_uploaded_file($_FILES['hinhanh']['tmp_name'], 'uploads/'.$ha);
}

    $sql = "insert into dieutri values(:id, :nv_id, :loaibenh, :htbn, :nbd, :nkt, :nx, :ha)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':id' =>$_POST['id'],
        ':nv_id' =>$_POST['nv_id'],
        ':loaibenh' =>$_POST['loaibenh'],
        ':htbn' =>$_POST['htbn'],
        ':nbd' =>$_POST['ngaybatdau'],
        ':nkt' =>$_POST['ngayketthuc'],
        ':nx' =>$_POST['nhanxet'],
        ':ha' =>$ha

    ]);

    if($stmt->rowCount()>0){
        echo "
        <script>
            alert('Them thanh cong');
            window.location.href='index.php';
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
        <h1>Them phieu dieu tri</h1>
        <form method="post" enctype="multipart/form-data">
            <label>ID</label>
            <input type="text" name="id" required>
            <label>nv_id</label>
            <input type="text" name="nv_id" required>
            <label>Loai benh</label>
            <input type="text" name="loaibenh" required>
            <label>htbn</label>
            <input type="text" name="htbn" required>
            <label>Ngay bat dau</label>
            <input type="datetime-local" name="ngaybatdau" required>
            <label>Ngay ket thuc</label>
            <input type="datetime-local" name="ngayketthuc" required>
            <label>Nhan xet</label>
            <textarea name="nhanxet" rows = "5"></textarea>
            <label>hinhanh</label>
            <input type="file" name="hinhanh">
            <button type="submit" name="submit">Them</button>
            </form>
    </div>
</body>
</html>