<?php
session_start();
require_once "database.php";
$db = new Database();

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // lấy thông tin sản phẩm từ db
    $sql = "SELECT * FROM product WHERE MaSanPham = $id";
    $res = $db->select($sql);
    
    if ($res && $res->num_rows > 0) {
        $product = $res->fetch_assoc();
        
        // tạo cấu trúc sản phẩm trong giỏ
        $item = [
            'id' => $product['MaSanPham'],
            'ten' => $product['TenSanPham'],
            'gia' => $product['GiaSanPham'],
            'hinh' => $product['hinh'],
            'soluong' => 1
        ];

        // nếu giỏ hàng đã có sản phẩm này thì tăng số lượng
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['soluong'] += 1;
        } else {
            // nếu chưa có thì thêm mới vào giỏ
            $_SESSION['cart'][$id] = $item;
        }
    }
}

// sau khi xử lý xong, quay lại trang giỏ hàng
header("Location: cart.php");
exit();
?>