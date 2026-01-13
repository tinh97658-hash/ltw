<?php
include("conn.php");
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}
$id=$_GET['id'];
$sql1= "select * from nhansu where id = :id";
$stmt1 = $conn->prepare($sql1);
$stmt1->execute([
    ':id' => $id,
]);

$ns = $stmt1 -> fetch(PDO::FETCH_ASSOC);

if(isset($_POST['submit'])){

$ha = $ns['hinhanh'];
if(isset($_FILES['ha']['name']) && $_FILES['ha']['name'] != ''){
    $ha= $_FILES['ha']['name'];
    move_uploaded_file($_FILES['ha']['tmp_name'], 'uploads/'.$ha);

}


    $sql = "update nhansu set id =:id, phongban_id =:pb, trangthai = :tt, trinhdo_kt = :tdkt, hoten = :ht, dienthoai = :sdt, email =:email, hinhanh = :ha where id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':id' => $id,
        ':pb' => $_POST['pb'],
        ':tt' => $_POST['tt'],
        ':tdkt' => $_POST['tdkt'],
        ':ht' => $_POST['ht'],
        ':sdt' => $_POST['sdt'],
        ':email' => $_POST['email'],
        ':ha' => $ha,
    ]);

    if($stmt->rowCount() >0){
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        header("Location: index.php");
    }

 }

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa nhân sự</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div>
        <form method="post" enctype="multipart/form-data">
            <h1>Sua nhan su</h1>
            <label>Id</label>
            <input type="text" name = "id" readonly value="<?= htmlspecialchars($ns['id'])?>">
            <label>Phong ban</label>
            <input type="text" name="pb" required value="<?= htmlspecialchars($ns['phongban_id'])?>">
            <label>Trang thai</label>
            <input type="text" name = "tt" required value="<?= htmlspecialchars($ns['trangthai'])?>">
            <label>Trinh do ki thuat</label>
            <input type="text" name="tdkt" required value="<?= htmlspecialchars($ns['trinhdo_kt'])?>">
            <label>Ho va Ten</label>
            <input type="text" name = "ht" required value="<?= htmlspecialchars($ns['hoten'])?>">
            <label>So dien thoai</label>
            <input type="text" name="sdt" required value="<?= htmlspecialchars($ns['dienthoai'])?>">
            <label>Email</label>
            <input type="text" name = "email" required value="<?= htmlspecialchars($ns['email'])?>">
            <label>Hinh anh</label>
            <img src ="uploads/<?php echo htmlspecialchars($ns['hinhanh'])?>" >
            <input type="file" name="ha">

            <button type="submit" name="submit">Sua</button>
            </form>
    </div>
</body>
</html>