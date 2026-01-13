<?php
include("conn.php");

$id = $_GET['id'];
$sql = "DELETE FROM SanPham WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->execute([':id' => $id]);

header("Location: index.php");
?>
