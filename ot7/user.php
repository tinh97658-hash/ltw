<?php
include("conn.php");
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}


$sql = "select * from nhansu";
$stmt = $conn->prepare($sql);
$stmt->execute();



?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{ margin: 0; background: #f5f5f5; }
        header{
            display: flex;
            justify-content: center;
            align-items: center;
            background: lightgreen;
            padding: 20px;
            margin-bottom: 20px;
            position: relative;
        }
        header h1{ margin: 0; }
        .logout{
            position: absolute;
            right: 20px;
            padding: 8px 15px;
            background: lightcoral;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        div{
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        .add{
            padding: 10px 20px;
            background: lightgreen;
            border: none;
            border-radius: 4px;
            margin-bottom: 20px;
            cursor: pointer;
        }
        table{
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
        }
        th, td{
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th{ background: lightgray; }
        img{
            width: 100px;
            height: 100px;
            object-fit: cover;
        }
        footer{
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-top: 50px;
            padding: 20px;
        }
        footer h2{ margin: 5px 0; }
    </style>
</head>
<header>
    <h1>Danh sach nhan su</h1>
    <button class="logout" onclick="location.href='logout.php'">Dang xuat</button>
</header>
<body>
<div>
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