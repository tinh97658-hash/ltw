<?php 
include("conn.php");
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}
$id = $_GET['id'];
$sql1="select * from phieumuon where id = :id";
$stmt1 = $conn->prepare($sql1);
$stmt1->execute([
    ':id' => $id
]);
$row = $stmt1->fetch(PDO::FETCH_ASSOC);

if(isset($_POST['submit'])){

$ha = $row['hinhanh'];
if(isset($_FILES['hinhanh']['name']) && !empty($_FILES['hinhanh']['name'])){
    $ha = $_FILES['hinhanh']['name'];
    move_uploaded_file($_FILES['hinhanh']['tmp_name'], 'uploads/'.$ha);
}



    $sql = "update phieumuon set id =:id, nv_id = :nv_id, dg_id = :dg_id, ngaylapphieu = :ngay, ghichu = :gc, trangthai = :tt, hinhanh = :ha where id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':id' => $id,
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
        alert('Sua thanh cong');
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
        <h1>Sua phieu muon</h1>
        <form method="post" enctype="multipart/form-data">
            <label>Nhap Id</label>
            <input type="text" name="id" readonly value = "<?= htmlspecialchars($row['id']) ?>">
            <label>Nhap ma nhan vien</label>
            <input type="text" name="nv_id" required value = "<?= htmlspecialchars($row['nv_id']) ?>" >
            <label>Nhap Ma doc gia</label>
            <input type="text" name="dg_id" required value = "<?= htmlspecialchars($row['dg_id']) ?>">
            <label>Nhap Ngay lap phieu</label>
            <input type="datetime-local" name="ngaylapphieu" required value = "<?= htmlspecialchars($row['ngaylapphieu']) ?>">
            <label>Nhap ghi chu</label>
            <textarea rows="5" name="ghichu"><?= htmlspecialchars($row['ghichu']) ?></textarea >
            <label>Nhap trang thai</label>
            <input type="text" name="trangthai" required value = "<?= htmlspecialchars($row['trangthai']) ?>">
            <label>Hinh anh</label>
            <img src = "uploads/<?= htmlspecialchars($row['hinhanh']) ?>">
            <input type="file" name="hinhanh">
            <button type="submit" name="submit">Sua</button>


        </form>
    </div>
</body>
</html>