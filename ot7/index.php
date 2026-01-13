<?php
include("conn.php");
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}


$sql = "select * from nhansu";

if(isset($_POST['submit'])){
    $key = $_POST['key'];
    $sql .= " where id like '%$key%' or hoten like '%$key%' or dienthoai like '%$key%' or email like '%$key%'";
}
$stmt = $conn->prepare($sql);
$stmt->execute();

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách nhân sự</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="index-page">
<header>
    <h1>Danh sach nhan su</h1>
    <button class="logout" onclick="location.href='logout.php'">Dang xuat</button>
</header>
<div>
    <button class="add" onclick="location.href='add.php'">Them nhan su</button>
    <form method="post" class="form-tk">
        <label>Search:</label>
        <input type="text" name="key" >
        <button type="submit" name="submit">Search</button>
        
    </form>
    <br>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Phong ban</th>
                <th>Trang thai</th>
                <th>Trinh do ki thuat</th>
                <th>Ho va ten</th>
                <th>Dien thoai</th>
                <th>Email</th>
                <th>Hinh anh</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $stmt->fetch(PDO::FETCH_ASSOC)):   ?>
                <tr>
                    <td><?= htmlspecialchars($row['id'])?></td>
                    <td><?= htmlspecialchars($row['phongban_id'])?></td>
                    <td><?= htmlspecialchars($row['trangthai'])?></td>
                    <td><?= htmlspecialchars($row['trinhdo_kt'])?></td>
                    <td><?= htmlspecialchars($row['hoten'])?></td>
                    <td><?= htmlspecialchars($row['dienthoai'])?></td>
                    <td><?= htmlspecialchars($row['email'])?></td>
                    <td><img src ="uploads/<?php echo htmlspecialchars($row['hinhanh'])?>" ></td>
                    <td><button onclick="location.href='edit.php?id=<?= htmlspecialchars($row['id'])?>'">Edit</button></td>
                    <td>
                        <button onclick="if(confirm('Ban co chac chan muon xoa nhan su nay khong?')){ location.href='delete.php?id=<?= htmlspecialchars($row['id'])?>'; }">
                            Delete
                        </button>
                    </td>
                    
                </tr>
            <?php endwhile;?>
        </tbody>
    </table>
</div>
    
</body>
<footer>
    <h1>Vu Duc Tinh - 97658</h1>
    <h2> User:<?= htmlspecialchars($_SESSION['tendaydu'])?></h2>
    <h2><?php
    if((int)$_SESSION['quyen'] == 1){
        echo "Admin";
    } else {
        echo "User";
    }
    ?></h2>
</footer>
</html>