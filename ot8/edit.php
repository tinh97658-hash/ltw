<?php
include("conn.php");
$id = $_GET['id'];

$sql1="select * from dieutri where id = :id";
$stmt1 = $conn->prepare($sql1);
$stmt1->execute([
    ':id' => $id
]);
$row = $stmt1->fetch(PDO::FETCH_ASSOC);


if(isset($_POST['submit'])){
$ha = $row['hinhanh'];
if(isset($_FILES['hinhanh']['name']) && !empty(($_FILES['hinhanh']['name']))){
    $ha = $_FILES['hinhanh']['name'];
    move_uploaded_file($_FILES['hinhanh']['tmp_name'], 'uploads/'.$ha);
}

    $sql = "update dieutri set nv_id = :nv_id,loaibenh = :loaibenh,htbn= :htbn,ngaybatdau=:nbd,ngayketthuc=:nkt,nhanxet= :nx,hinhanh= :ha where id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':id' =>$id,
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
            alert('Sua thanh cong');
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
        <h1>Sua phieu dieu tri</h1>
        <form method="post" enctype="multipart/form-data">
            <label>ID</label>
            <input type="text" name="id" readonly value="<?= htmlspecialchars($row['id']) ?>">
            <label>nv_id</label>
            <input type="text" name="nv_id" value="<?= htmlspecialchars($row['nv_id']) ?>">
            <label>Loai benh</label>
            <input type="text" name="loaibenh" value="<?= htmlspecialchars($row['loaibenh']) ?>">
            <label>htbn</label>
            <input type="text" name="htbn" value="<?= htmlspecialchars($row['htbn']) ?>">
            <label>Ngay bat dau</label>
            <input type="datetime-local" name="ngaybatdau" value="<?= htmlspecialchars($row['ngaybatdau']) ?>">
            <label>Ngay ket thuc</label>
            <input type="datetime-local" name="ngayketthuc" value="<?= htmlspecialchars($row['ngayketthuc']) ?>">
            <label>Nhan xet</label>
            <textarea name="nhanxet" rows = "5">
                <?= htmlspecialchars($row['nhanxet']) ?>
            </textarea>
            <label>hinhanh</label>
            <img src = "uploads/<?= htmlspecialchars($row['hinhanh']) ?>" alt="Hinh anh">
            <input type="file" name="hinhanh">
            <button type="submit" name="submit">Sua</button>
            </form>
    </div>
</body>
</html>