<?php
include("conn.php");
$id = $_GET['id'];

// Lay thong tin san pham
$sql1 = "SELECT * FROM SanPham WHERE id = :id";
$stmt1 = $conn->prepare($sql1);
$stmt1->execute([':id' => $id]);
$row = $stmt1->fetch(PDO::FETCH_ASSOC);

// Lay danh sach loai san pham
$sqlLoai = "SELECT * FROM LoaiSanPham";
$stmtLoai = $conn->prepare($sqlLoai);
$stmtLoai->execute();

if(isset($_POST['submit'])){
    $sql = "UPDATE SanPham SET ten_sp=:ten_sp, gia=:gia, so_luong=:so_luong, loai_id=:loai_id WHERE id=:id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':id' => $id,
        ':ten_sp' => $_POST['ten_sp'],
        ':gia' => $_POST['gia'],
        ':so_luong' => $_POST['so_luong'],
        ':loai_id' => $_POST['loai_id']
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
    <title>Sua san pham</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <form method="post">
        <h1>Sua san pham</h1>
        <label>ID</label>
        <input type="text" value="<?= htmlspecialchars($row['id']) ?>" readonly>
        <label>Ten san pham</label>
        <input type="text" name="ten_sp" value="<?= htmlspecialchars($row['ten_sp']) ?>" required>
        <label>Gia</label>
        <input type="number" name="gia" value="<?= htmlspecialchars($row['gia']) ?>" required>
        <label>So luong</label>
        <input type="number" name="so_luong" value="<?= htmlspecialchars($row['so_luong']) ?>" required>
        <label>Loai san pham</label>
        <select name="loai_id" required>
            <?php while($loai = $stmtLoai->fetch(PDO::FETCH_ASSOC)): ?>
                <option value="<?= $loai['id'] ?>" <?= $loai['id']==$row['loai_id']?'selected':'' ?>>
                    <?= htmlspecialchars($loai['ten_loai']) ?>
                </option>
            <?php endwhile; ?>
        </select>
        <button type="submit" name="submit">Luu</button>
        <button type="button" class="back" onclick="location.href='index.php'">Quay lai</button>
    </form>
</body>
</html>
