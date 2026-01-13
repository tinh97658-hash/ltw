<?php
include("conn.php");
session_start();

// Them loai san pham
if(isset($_POST['add'])){
    $sql = "INSERT INTO LoaiSanPham (ten_loai, mo_ta) VALUES (:ten_loai, :mo_ta)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':ten_loai' => $_POST['ten_loai'],
        ':mo_ta' => $_POST['mo_ta']
    ]);
    header("Location: loai.php");
}

// Xoa loai san pham
if(isset($_GET['delete'])){
    $sql = "DELETE FROM LoaiSanPham WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':id' => $_GET['delete']]);
    header("Location: loai.php");
}

// Lay danh sach loai
$sqlList = "SELECT * FROM LoaiSanPham";
$stmtList = $conn->prepare($sqlList);
$stmtList->execute();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quan ly loai san pham</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="index-page">
    <header>
        <h1>Quan ly loai san pham</h1>
        <button class="logout" onclick="location.href='index.php'">Quay lai</button>
    </header>
    <div>
        <h3>Them loai moi</h3>
        <form method="post" class="form-tk">
            <input type="text" name="ten_loai" placeholder="Ten loai" required>
            <input type="text" name="mo_ta" placeholder="Mo ta">
            <button type="submit" name="add">Them</button>
        </form>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Ten loai</th>
                    <th>Mo ta</th>
                    <th>Thao tac</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $stmtList->fetch(PDO::FETCH_ASSOC)) : ?>
                <tr>
                    <td><?= htmlspecialchars($row['id']) ?></td>
                    <td><?= htmlspecialchars($row['ten_loai']) ?></td>
                    <td><?= htmlspecialchars($row['mo_ta']) ?></td>
                    <td>
                        <button class="delete" onclick="if(confirm('Xoa loai nay?')) location.href='loai.php?delete=<?= $row['id'] ?>'">Xoa</button>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
