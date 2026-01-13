<?php
include("conn.php");
session_start();

$sql = "select * from dieutri";
$key = '';
if(isset($_POST['submit'])){
    $key = $_POST['key'];
    $sql.=" where nv_id like '%$key%' or htbn like '%$key%'"; 
}
$stmt = $conn->prepare($sql);
$stmt->execute();

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="index-page">
    <header>
        <h1>Danh sach dieu tri</h1>
        <button class="logout" onclick="location.href='logout.php'">Logout</button>
    </header>
    <div>
        <button class="add" onclick="location.href='add.php'">Them phieu dieu tri</button>
        <form method="post" class="form-tk">
            <label>Search</label>
            <input type="text" name="key">
            <button type="submit" name="submit">Search</button>
        </form>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nhan vien</th>
                    <th>Loai benh</th>
                    <th>Benh nhan</th>
                    <th>Ngay bat dau</th>
                    <th>Ngay ket thuc</th>
                    <th>Nhan xet</th>
                    <th>Hinh anh</th>
                    <th></th>
                    
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) : ?>
                    <tr>
                        <td>
                            <?= htmlspecialchars($row['id']) ?>
                        </td>
                        <td>
                            <?= htmlspecialchars($row['nv_id']) ?>
                        </td>
                        <td>
                            <?= htmlspecialchars($row['loaibenh']) ?>
                        </td>
                        <td>
                            <?= htmlspecialchars($row['htbn']) ?>
                        </td>
                        <td>
                            <?= htmlspecialchars($row['ngaybatdau']) ?>
                        </td>
                        <td>
                            <?= htmlspecialchars($row['ngayketthuc']) ?>
                        </td>
                        <td>
                            <?= htmlspecialchars($row['nhanxet']) ?>
                        </td>
                        <td>
                            <img src = "uploads/<?= htmlspecialchars($row['hinhanh']) ?>" alt="Hinh anh">
                        </td>
                        <td>
                            <button class="edit" onclick="location.href='edit.php?id=<?= htmlspecialchars($row['id']) ?>'">Edit</button>
                        </td>
                    </tr>
                    <?php endwhile ;?>
            </tbody>
        </table>
    </div>
</body>
</html>