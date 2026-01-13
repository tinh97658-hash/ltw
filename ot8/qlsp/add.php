<?php
include("conn.php");

// Lay danh sach loai san pham
$sqlLoai = "SELECT * FROM LoaiSanPham";
$stmtLoai = $conn->prepare($sqlLoai);
$stmtLoai->execute();

if(isset($_POST['submit'])){
    $sql = "INSERT INTO SanPham (ten_sp, gia, so_luong, loai_id) VALUES (:ten_sp, :gia, :so_luong, :loai_id)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':ten_sp' => $_POST['ten_sp'],
        ':gia' => $_POST['gia'],
        ':so_luong' => $_POST['so_luong'],
        ':loai_id' => $_POST['loai_id']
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
    <title>Them san pham</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <form method="post">
        <h1>Them san pham</h1>
        <label>Ten san pham</label>
        <input type="text" name="ten_sp" required>
        <label>Gia</label>
        <input type="number" name="gia" required>
        <label>So luong</label>
        <input type="number" name="so_luong" required>
        <label>Loai san pham</label>
        <select name="loai_id" required>
            <option value="">-- Chon loai --</option>
            <?php while($loai = $stmtLoai->fetch(PDO::FETCH_ASSOC)): ?>
                <option value="<?= $loai['id'] ?>"><?= htmlspecialchars($loai['ten_loai']) ?></option>
            <?php endwhile; ?>
        </select>
        <button type="submit" name="submit">Them</button>
        <button type="button" class="back" onclick="location.href='index.php'">Quay lai</button>
    </form>
</body>
</html>
