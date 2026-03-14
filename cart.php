<?php
session_start();
require_once "database.php";
$db = new Database();

// 1. xử lý các thao tác cập nhật giỏ hàng qua url
if (isset($_GET['action'])) {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    switch ($_GET['action']) {
        case 'delete':
            unset($_SESSION['cart'][$id]);
            break;
            
        case 'update':
            $change = isset($_GET['change']) ? intval($_GET['change']) : 0;
            if (isset($_SESSION['cart'][$id])) {
                $_SESSION['cart'][$id]['soluong'] += $change;
                if ($_SESSION['cart'][$id]['soluong'] < 1) unset($_SESSION['cart'][$id]);
            }
            break;
            
        case 'clear':
            unset($_SESSION['cart']);
            break;
    }
    header("Location: cart.php");
    exit();
}

// 2. xử lý đặt hàng (checkout)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['place_order'])) {
    // lưu ý: đây là nơi bạn sẽ insert vào bảng 'cart' và 'cart_details' trong database
    // vì cấu trúc bảng 'cart' của bạn đơn giản, mình sẽ xử lý tạm thời:
    unset($_SESSION['cart']);
    echo "<script>alert('đặt hàng thành công!'); window.location.href='index.php';</script>";
    exit();
}

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$subtotal = 0;
foreach($cart as $item) {
    $subtotal += $item['gia'] * $item['soluong'];
}
$shipping = ($subtotal > 0) ? 30000 : 0;
$total = $subtotal + $shipping;
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="./public/images/icon_web.png" type="image/icon type">
    <title>giỏ hàng - TTP SHOP</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gray-50">
    <header class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <a href="index.php" class="text-3xl font-bold text-blue-600 italic"><img src="public/images/icon_web.png"
                    alt="home" class="w-30 h-20"></a>
            <div class="flex items-center space-x-4">
                <?php if(isset($_SESSION['user_name'])): ?>
                <span class="text-sm">chào, <b><?php echo $_SESSION['user_name']; ?></b></span>
                <?php endif; ?>
                <a href="index.php" class="text-gray-500 hover:text-blue-600">Tiếp tục mua sắm</a>
            </div>
        </div>
    </header>

    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-8"><i class="fas fa-shopping-cart mr-3"></i>Giỏ hàng của bạn</h1>

        <?php if (empty($cart)): ?>
        <div class="text-center py-16 bg-white rounded-xl shadow">
            <i class="fas fa-shopping-cart text-gray-200 text-8xl mb-6"></i>
            <h2 class="text-2xl font-bold text-gray-800 mb-4">giỏ hàng trống</h2>
            <a href="index.php"
                class="inline-block bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 transition font-semibold">mua
                sắm ngay</a>
        </div>
        <?php else: ?>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="divide-y">
                        <?php foreach ($cart as $id => $item): ?>
                        <div class="p-6 flex items-center gap-6">
                            <img src="public/images/<?php echo $item['hinh']; ?>"
                                class="w-24 h-32 object-cover rounded-lg">
                            <div class="flex-1">
                                <h3 class="font-bold text-lg text-gray-800"><?php echo $item['ten']; ?></h3>
                                <p class="text-blue-600 font-bold mt-2"><?php echo number_format($item['gia']); ?>đ</p>
                                <div class="flex items-center gap-4 mt-4">
                                    <div class="flex items-center border rounded-lg">
                                        <a href="cart.php?action=update&id=<?php echo $id; ?>&change=-1"
                                            class="px-3 py-1 bg-gray-100 hover:bg-gray-200">-</a>
                                        <span class="px-4 font-bold"><?php echo $item['soluong']; ?></span>
                                        <a href="cart.php?action=update&id=<?php echo $id; ?>&change=1"
                                            class="px-3 py-1 bg-gray-100 hover:bg-gray-200">+</a>
                                    </div>
                                    <a href="cart.php?action=delete&id=<?php echo $id; ?>"
                                        class="text-red-500 text-sm hover:underline">xóa</a>
                                </div>
                            </div>
                            <div class="text-right font-black text-xl">
                                <?php echo number_format($item['gia'] * $item['soluong']); ?>đ
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="mt-6 flex justify-between">
                    <a href="index.php" class="text-blue-600 font-bold">← tiếp tục mua sắm</a>
                    <a href="cart.php?action=clear" onclick="return confirm('xóa sạch giỏ hàng?')"
                        class="text-red-500 font-bold">xóa tất cả</a>
                </div>
            </div>

            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-md p-6 sticky top-24">
                    <h2 class="text-xl font-bold mb-6">tóm tắt đơn hàng</h2>
                    <div class="space-y-4 mb-6 border-b pb-6">
                        <div class="flex justify-between text-gray-600">
                            <span>tạm tính:</span>
                            <span class="font-bold text-gray-800"><?php echo number_format($subtotal); ?>đ</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>phí vận chuyển:</span>
                            <span class="font-bold text-gray-800"><?php echo number_format($shipping); ?>đ</span>
                        </div>
                        <div class="flex justify-between text-xl font-black">
                            <span>tổng cộng:</span>
                            <span class="text-red-600"><?php echo number_format($total); ?>đ</span>
                        </div>
                    </div>

                    <form action="cart.php" method="POST">
                        <h3 class="font-bold mb-4 italic">thông tin nhận hàng</h3>
                        <input type="text" name="name" placeholder="họ tên người nhận" required
                            class="w-full border p-3 rounded-lg mb-3 outline-none focus:border-blue-500">
                        <input type="tel" name="phone" placeholder="số điện thoại" required
                            class="w-full border p-3 rounded-lg mb-3 outline-none focus:border-blue-500">
                        <textarea name="address" placeholder="địa chỉ giao hàng" required
                            class="w-full border p-3 rounded-lg mb-6 outline-none focus:border-blue-500"></textarea>

                        <button type="submit" name="place_order"
                            class="w-full bg-blue-600 text-white py-4 rounded-xl font-bold text-lg shadow-lg hover:bg-blue-700 transition">
                            đặt hàng ngay
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</body>

</html>