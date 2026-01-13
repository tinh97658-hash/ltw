<?php
include("conn.php");
session_start();

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}


$sql = "select * from phieumuon";
$key = '';
if(isset($_POST['key'])){
    $key = $_POST['key'];
    $sql .= " where nv_id like '%$key%' or dg_id like '%$key%'";
}
$stmt = $conn->prepare($sql);
$stmt->execute();


?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel = "stylesheet" href = "style.css">
    <title>Document</title>
</head>
<body class = "index-page">
    <div >
    <header>
        <h1>Muon sach thu vien</    h1>
    <button class = "logout" onclick="location.href='logout.php'">Logout</button>
    </header>

    <form method="post" class="form-tk">
        <label>Search</label>
        <input type="text" name="key">
        <button type="submit" name="submit">Search</button>
        <br>
    </form>
    <table>
        <thead>
            <tr>
                <th>Id</th>
                <th>Nhan vien</th>
                <th>Doc gia</th>
                <th>Ngay lap</th>
                <th>Ghi chu</th>
                <th>Trang thai</th>
                <th>Hinh anh</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $stmt->fetch(PDO::FETCH_ASSOC)) :  ?>
                <tr>
                    <td>
                        <?= htmlspecialchars($row['id']) ?>
                    </td>
                    <td>
                        <?= htmlspecialchars($row['nv_id']) ?>
                    </td>
                    <td>
                        <?= htmlspecialchars($row['dg_id']) ?>
                    </td>
                    <td>
                        <?= htmlspecialchars($row['ngaylapphieu']) ?>
                    </td>
                    <td>
                        <?= htmlspecialchars($row['ghichu']) ?>
                    </td>
                    <td>
                        <?= htmlspecialchars($row['trangthai']) ?>
                    </td>
                    <td>
                        <img src = "uploads/<?= htmlspecialchars($row['hinhanh']) ?>">
                    </td>
                    
                </tr>

                <?php endwhile; ?>
        </tbody>
    </table>
</div>
<footer>
    <h1> Vu duc Tinh - 97658</h1>
    <h2><?= htmlspecialchars($_SESSION['tendaydu'])?> 
                <?php if ((int)$_SESSION['quyenhan'] == 0){
                    echo"Admin";
                }else{
                    echo"user";
                }
                ?>

    </h2>

</footer>
</body>
</html>