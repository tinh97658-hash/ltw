<?php
include("conn.php");
session_start();

$sql = "SELECT * FROM khachhang";
$key = '';
if(isset($_POST['submit'])){
    $key = $_POST['key'];
    $sql .= " WHERE hoten LIKE '%$key%' OR sodienthoai LIKE '%$key%'"; 
}
$stmt = $conn->prepare($sql);
$stmt->execute();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quan ly khach hang</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="index-page">
    <header>
        <h1>Danh sach khach hang</h1>
        <button class="logout" onclick="location.href='logout.php'">Logout</button>
    </header>
    <div>
        <button class="add" onclick="location.href='add.php'">Them khach hang</button>
        <form method="post" class="form-tk">
            <label>Tim kiem</label>
            <input type="text" name="key" value="<?= htmlspecialchars($key) ?>">
            <button type="submit" name="submit">Tim</button>
        </form>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Ho ten</th>
                    <th>Email</th>
                    <th>So dien thoai</th>
                    <th>Dia chi</th>
                    <th>Ngay sinh</th>
                    <th>Gioi tinh</th>
                    <th>Hinh anh</th>
                    <th>Thao tac</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) : ?>
                <tr>
                    <td><?= htmlspecialchars($row['id']) ?></td>
                    <td><?= htmlspecialchars($row['hoten']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['sodienthoai']) ?></td>
                    <td><?= htmlspecialchars($row['diachi']) ?></td>
                    <td><?= htmlspecialchars($row['ngaysinh']) ?></td>
                    <td><?= htmlspecialchars($row['gioitinh']) ?></td>
                    <td>
                        <?php if($row['hinhanh']): ?>
                            <img src="uploads/<?= htmlspecialchars($row['hinhanh']) ?>" alt="Hinh anh">
                        <?php endif; ?>
                    </td>
                    <td>
                        <button class="edit" onclick="location.href='edit.php?id=<?= $row['id'] ?>'">Sua</button>
                        <button class="delete" onclick="if(confirm('Ban co chac muon xoa?')) location.href='delete.php?id=<?= $row['id'] ?>'">Xoa</button>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
