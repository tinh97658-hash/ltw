<?php

session_start();

if(!isset($_SESSION["taikhoan"])){
    header("location:dangnhap.php");
    exit;
}
include('conn.php');
// Load nhanvien list for the select dropdown
$stmt_nv = $conn->prepare("SELECT * FROM nhanvien");
$stmt_nv->execute();
$nhanviens = $stmt_nv->fetchAll(PDO::FETCH_ASSOC);
if (isset($_POST['submit'])) {
    $id = $_POST['id'];
    $nhanvien_id = $_POST['nhanvien_id'];
    $trangthai = $_POST['trangthai'];
    $nguoiban = $_POST['nguoiban'];
    $dienthoai = $_POST['dienthoai'];
    $diachi = $_POST['diachi'];
    $ngaygiaohang = $_POST['ngaygiaohang'];
    $ghichu = $_POST['ghichu'];

$sql = "insert into vandon 
(id, nhanvien_id, trangthai, nguoiban, dienthoai, diachi, ngaygiaohang, ghichu) 
values(:id, :nhanvien_id, :trangthai, :nguoiban, :dienthoai, :diachi, :ngaygiaohang, :ghichu)";
$stmt = $conn->prepare($sql);
$query = $stmt->execute([
    ':id' => $id,
    ':nhanvien_id' => $nhanvien_id,
    ':trangthai' => $trangthai,
    ':nguoiban' => $nguoiban,
    ':dienthoai' => $dienthoai,
    ':diachi' => $diachi,
    ':ngaygiaohang' => $ngaygiaohang,
    ':ghichu' => $ghichu,
]
);

if ($query == false) {
    echo "Thêm thất bại, vui lòng thử lại!";
} else {
    header("location:vandon.php");
    exit;
}

    
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        label {
            display: inline-block;
            width: 150px;
            margin-bottom: 10px;
        }
        button{
            margin-top: 10px;
            padding: 5px 15px;
            background-color: green;
            text-align: center;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        form{
            display: flex;
            margin-top: 20px;
            flex-direction: column;
            width: 300px;
            margin-left: 200px;
        }
    </style>
</head>
<body>
    <h1>Thêm vận đơn</h1>
    <form method = "POST">
        <label for="id" > Ma van don</label>
        <input type = "number" name = "id" required>
        </br>
        <label for="nhanvien_id" > Nhan vien</label>
        <select name="nhanvien_id" required>
            <option value="">-- Chọn nhân viên --</option>
            <?php
            foreach ($nhanviens as $nv_row) {
                $selected = (isset($_POST['nhanvien_id']) && $_POST['nhanvien_id'] == $nv_row['id']) ? ' selected' : '';
                echo '<option value="' . htmlspecialchars($nv_row['id']) . '"' . $selected . '>' . htmlspecialchars($nv_row['hovaten']) . '</option>';
            }
            ?>
        </select>
        </br>
        <label for="trangthai" > Trang thai</label>
        <input type = "text" name = "trangthai" required>
        </br>
        <label for="nguoiban" > Nguoi ban</label>
        <input type = "text" name = "nguoiban" required>
        </br>
        <label for="dienthoai" > Dien thoai</label>
        <input type = "text" name = "dienthoai" required>
        </br>
        <label for="diachi" > Dia chi</label>
        <input type = "text" name = "diachi" required>
        </br>
        <label for="ngaygiaohang" > Ngay giao hang</label>
        <input type = "datetime-local" name = "ngaygiaohang" required>
        </br>
        <label for="ghichu" > Ghi chu</label>
        <input type = "text" name = "ghichu" required>
        </br>
        <button type="submit" name = "submit" value = "submit"> Luu lai</button>

    </form>
</body>
</html>