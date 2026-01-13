<?php
include("conn.php");
if (!isset($_SESSION["username"])){
    header("Location: login.php");
    exit;
} 
$sql1= "SELECT * from user;";
$stmt1 = $conn->prepare($sql1);
$stmt1->execute();
$nv = $stmt1->fetchAll(PDO::FETCH_ASSOC);
$id = $_GET["id"];
$sql2 = "select * from vandon where id = :id;";
$stmt2 = $conn->prepare($sql2);
$stmt2->execute([':id'=>$id]);
$vd = $stmt2->fetch(PDO::FETCH_ASSOC);




if (isset($_POST["submit"])){
    $hinhanh ="";
    if (!empty($_FILES['hinhanh']['name'])) {
    $hinhanh = $_FILES['hinhanh']['name'];
    move_uploaded_file($_FILES['hinhanh']['tmp_name'], "uploads/" . $hinhanh);
}


    $sql = "update vandon set nhanvien_id = :nhanvien_id, trangthai = :trangthai, nguoiban = :nguoiban, dienthoai = :dienthoai, diachi = :diachi, ngaygiaohang = :ngaygiaohang, hinhanh = :hinhanh where id = :id;";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':id' => $_POST['id'],
        ':nhanvien_id' => $_POST['nhanvien'],
        ':trangthai' => $_POST['trangthai'],
        ':nguoiban' => $_POST['nguoiban'],
        ':dienthoai' => $_POST['dienthoai'],
        ':diachi' => $_POST['diachi'],
        ':ngaygiaohang' => $_POST['ngaygiaohang'],
        ':hinhanh' => $hinhanh
    ]); 
    if($stmt){
        echo '
        <script>
            alert("sua van don thanh cong");
        </script>';
        header("Location: index.php");
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>sua van don</title>
    <style>
        form{
            display: flex;
            flex-direction: column;
            width: 400px;
        }
        input, select{
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <h1> Sua van don</h1>

    <form method="POST" enctype="multipart/form-data">
        <label for="id"> Ma van don</label>
        <input type ="text" name="id" value="<?php echo htmlspecialchars($vd['id']); ?>" required>
        <label for="nhanvien"> Nhan vien</label>
        <select name="nhanvien" required>
            <?php foreach($nv as $n): ?>
                <option value="<?php echo $n['id'] ?>"><?php echo $n['tendaydu'] ?></option>
            <?php endforeach; ?>
        </select> 
        <label for="trangthai"> Trang thai</label>
        <input type="text" name="trangthai" value="<?php echo htmlspecialchars($vd['trangthai']); ?>" required>
        <label for="nguoiban"> Nguoi ban</label>
        <input type="text" name="nguoiban" value="<?php echo htmlspecialchars($vd['nguoiban']); ?>" required>
        <label for="dienthoai"> Dien thoai</label>
        <input type="text" name="dienthoai" value="<?php echo htmlspecialchars($vd['dienthoai']); ?>" required>
        <label for="diachi"> Diachi</label>
        <input type="text" name="diachi" value="<?php echo htmlspecialchars($vd['diachi']); ?>" required>
        <label for="ngaygiaohang"> Ngay giao hang</label>
        <input type="datetime-local" name="ngaygiaohang" required>
        <label for="hinhanh"> Hinh anh</label>
        <input type="file" name="hinhanh">
        <button type = "submit" name = "submit"> Sua van don</button>
    </form>
</body>
</html>