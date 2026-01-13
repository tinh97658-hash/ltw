<?php
// ============================================
// FILE XỬ LÝ AJAX - PAGE 5
// Liệt kê độc giả đã mượn TẤT CẢ sách
// ============================================

require_once 'conn.php';

$action = isset($_POST['action']) ? $_POST['action'] : '';

// Load danh sách độc giả đã mượn tất cả sách
if($action == 'loadDocGiaMuonHetSach') {
    
    // ============================================
    // PHƯƠNG PHÁP: Phép chia (Division) trong SQL
    // ============================================
    // Tìm độc giả mà KHÔNG TỒN TẠI sách nào mà độc giả đó chưa mượn
    // Nói cách khác: Mọi sách đều được độc giả này mượn
    
    $sql = "SELECT d.MADOCGIA, d.TENDOCGIA 
            FROM DOCGIA d 
            WHERE NOT EXISTS (
                SELECT s.MASACH 
                FROM SACH s 
                WHERE NOT EXISTS (
                    SELECT m.MASACH 
                    FROM MUONSACH m 
                    WHERE m.MADOCGIA = d.MADOCGIA 
                    AND m.MASACH = s.MASACH
                )
            )
            ORDER BY d.TENDOCGIA";
    
    /* 
    GIẢI THÍCH QUERY:
    1. Lấy tất cả độc giả
    2. Loại bỏ những độc giả mà TỒN TẠI ít nhất 1 cuốn sách chưa mượn
    3. Kết quả: Chỉ còn những độc giả đã mượn HẾT tất cả sách
    
    CÁCH KHÁC (dùng COUNT):
    SELECT d.MADOCGIA, d.TENDOCGIA 
    FROM DOCGIA d 
    WHERE (SELECT COUNT(DISTINCT m.MASACH) 
           FROM MUONSACH m 
           WHERE m.MADOCGIA = d.MADOCGIA) 
          = 
          (SELECT COUNT(*) FROM SACH)
    */
    
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $stt = 1;
        while($row = $result->fetch_assoc()) {
            echo '<tr>';
            echo '<td>'.$stt.'</td>';
            echo '<td>'.$row['TENDOCGIA'].'</td>';
            echo '</tr>';
            $stt++;
        }
    } else {
        echo '<tr><td colspan="2">Chưa có độc giả nào mượn hết tất cả sách</td></tr>';
    }
}

$conn->close();
?>
