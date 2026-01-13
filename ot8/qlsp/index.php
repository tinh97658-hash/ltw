<?php
include("conn.php");
session_start();

$sql = "SELECT sp.*, lsp.ten_loai FROM SanPham sp LEFT JOIN LoaiSanPham lsp ON sp.loai_id = lsp.id";
$key = '';
if(isset($_POST['submit'])){
    $key = $_POST['key'];
    $sql = "SELECT sp.*, lsp.ten_loai FROM SanPham sp LEFT JOIN LoaiSanPham lsp ON sp.loai_id = lsp.id 
            WHERE sp.ten_sp LIKE '%$key%' OR lsp.ten_loai LIKE '%$key%'"; 
}
$stmt = $conn->prepare($sql);
$stmt->execute();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quan ly san pham</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="index-page">
    <header>
        <h1>Danh sach san pham</h1>
        <button class="logout" onclick="location.href='logout.php'">Logout</button>
    </header>
    <div>
        <button class="add" onclick="location.href='add.php'">Them san pham</button>
        <button class="add" onclick="location.href='loai.php'">Quan ly loai SP</button>
        <form method="post" class="form-tk">
            <label>Tim kiem</label>
            <input type="text" name="key" value="<?= htmlspecialchars($key) ?>">
            <button type="submit" name="submit">Tim</button>
        </form>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Ten san pham</th>
                    <th>Gia</th>
                    <th>So luong</th>
                    <th>Loai san pham</th>
                    <th>Thao tac</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) : ?>
                <tr>
                    <td><?= htmlspecialchars($row['id']) ?></td>
                    <td><?= htmlspecialchars($row['ten_sp']) ?></td>
                    <td><?= number_format($row['gia'], 0, ',', '.') ?> VND</td>
                    <td><?= htmlspecialchars($row['so_luong']) ?></td>
                    <td><?= htmlspecialchars($row['ten_loai']) ?></td>
                    <td>
                        <button class="edit" onclick="location.href='edit.php?id=<?= $row['id'] ?>'">Sua</button>
                        <button class="delete" onclick="if(confirm('Xoa san pham nay?')) location.href='delete.php?id=<?= $row['id'] ?>'">Xoa</button>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
