<?php
include("conn.php");
$id = $_GET['id'];

$sql1 = "SELECT * FROM khachhang WHERE id = :id";
$stmt1 = $conn->prepare($sql1);
$stmt1->execute([':id' => $id]);
$row = $stmt1->fetch(PDO::FETCH_ASSOC);

if(isset($_POST['submit'])){
    $ha = $row['hinhanh'];
    if(isset($_FILES['hinhanh']['name']) && !empty($_FILES['hinhanh']['name'])){
        $ha = $_FILES['hinhanh']['name'];
        move_uploaded_file($_FILES['hinhanh']['tmp_name'], 'uploads/'.$ha);
    }

    $sql = "UPDATE khachhang SET hoten=:hoten, email=:email, sodienthoai=:sdt, 
            diachi=:diachi, ngaysinh=:ngaysinh, gioitinh=:gioitinh, hinhanh=:hinhanh WHERE id=:id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':id' => $id,
        ':hoten' => $_POST['hoten'],
        ':email' => $_POST['email'],
        ':sdt' => $_POST['sodienthoai'],
        ':diachi' => $_POST['diachi'],
        ':ngaysinh' => $_POST['ngaysinh'],
        ':gioitinh' => $_POST['gioitinh'],
        ':hinhanh' => $ha
    ]);

    echo "<script>
        alert('Sua thanh cong!');
        window.location.href='index.php';
    </script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sua khach hang</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <form method="post" enctype="multipart/form-data">
        <h1>Sua khach hang</h1>
        <label>ID</label>
        <input type="text" value="<?= htmlspecialchars($row['id']) ?>" readonly>
        <label>Ho ten</label>
        <input type="text" name="hoten" value="<?= htmlspecialchars($row['hoten']) ?>" required>
        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($row['email']) ?>">
        <label>So dien thoai</label>
        <input type="text" name="sodienthoai" value="<?= htmlspecialchars($row['sodienthoai']) ?>">
        <label>Dia chi</label>
        <input type="text" name="diachi" value="<?= htmlspecialchars($row['diachi']) ?>">
        <label>Ngay sinh</label>
        <input type="date" name="ngaysinh" value="<?= htmlspecialchars($row['ngaysinh']) ?>">
        <label>Gioi tinh</label>
        <select name="gioitinh">
            <option value="Nam" <?= $row['gioitinh']=='Nam'?'selected':'' ?>>Nam</option>
            <option value="Nu" <?= $row['gioitinh']=='Nu'?'selected':'' ?>>Nu</option>
        </select>
        <label>Hinh anh hien tai</label>
        <?php if($row['hinhanh']): ?>
            <img src="uploads/<?= htmlspecialchars($row['hinhanh']) ?>" alt="Hinh anh" style="width:100px;height:100px;">
        <?php endif; ?>
        <label>Doi hinh anh</label>
        <input type="file" name="hinhanh">
        <button type="submit" name="submit">Luu</button>
        <button type="button" class="back" onclick="location.href='index.php'">Quay lai</button>
    </form>
</body>
</html>
