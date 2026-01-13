<?php
include("conn.php");
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}
$id = $_GET['id'];
$sql = "delete from phieumuon where id =:id";
$stmt = $conn->prepare($sql);
$stmt->execute(
    [
        ":id"=> $id
    ]
);
if($stmt->rowCount()>0){
        echo "
        <script>
        alert('Xoa thanh cong');
        window.location.href='index.php';
        </script>";
    }
?>