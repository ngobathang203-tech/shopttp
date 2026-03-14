<?php
session_start();
require_once "database.php";
$db = new Database();

// 1. lấy toàn bộ sản phẩm
$sql = "SELECT * FROM product ORDER BY MaSanPham DESC";
$result = $db->select($sql);

// 2. lấy danh sách danh mục
$sql_categories = "SELECT * FROM categrories";
$result_categories = $db->select($sql_categories);
$total_items = 0;
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $total_items += $item['soluong'];
    }
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <link rel="icon" href="./public/images/icon_web.png" type="image/icon type">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TTP Shop - Thời Trang Cao Cấp</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    * {
        transition: all 300ms ease;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    .product-card:hover img {
        transform: scale(1.05);
    }
    </style>
</head>

<body class="bg-white">
    <button id="chatToggleBtn"
        class="fixed bottom-6 right-6 bg-blue-600 text-white w-14 h-14 rounded-full shadow-lg flex items-center justify-center hover:bg-blue-700 hover:scale-105 transition-all z-50 outline-none">
        <i class="fas fa-comment-dots text-2xl"></i>
    </button>

    <div id="chatBox"
        class="fixed bottom-24 right-6 w-80 bg-white rounded-xl shadow-2xl overflow-hidden hidden z-50 flex-col border border-gray-200 transition-all duration-300"
        style="height: 450px;">

        <div class="bg-blue-600 text-white p-3 flex justify-between items-center shadow-sm">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-white rounded-full flex items-center justify-center">
                    <img src="./public/images/icon_web.png" alt="logo" class="w-6 h-6 object-contain rounded-full">
                </div>
                <div>
                    <h3 class="font-bold text-sm">Chat với TTPSHOP</h3>
                    <p class="text-[10px] text-blue-100 flex items-center gap-1"><span
                            class="w-2 h-2 bg-green-400 rounded-full inline-block"></span> Đang hoạt động</p>
                </div>
            </div>
            <button id="closeChatBtn" class="text-white hover:text-gray-200 focus:outline-none">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>

        <div id="chatMessages" class="flex-1 p-4 overflow-y-auto bg-gray-50 flex flex-col gap-3">
            <div class="flex items-start gap-2">
                <div
                    class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-[10px] flex-shrink-0 border border-blue-200">
                    Shop</div>
                <div
                    class="bg-white border border-gray-200 p-2 px-3 rounded-xl rounded-tl-none text-sm text-gray-700 shadow-sm max-w-[80%]">
                    Chào bạn! Bạn cần tư vấn về sản phẩm nào của shop ạ?
                </div>
            </div>
        </div>

        <div class="p-3 border-t bg-white flex items-center gap-2">
            <input type="text" id="chatInput" placeholder="Nhập tin nhắn..."
                class="flex-1 border border-gray-300 rounded-full px-4 py-2 text-sm focus:outline-none focus:border-blue-500 bg-gray-50 focus:bg-white transition-colors">
            <button id="sendMessageBtn"
                class="bg-blue-600 text-white w-10 h-10 rounded-full flex items-center justify-center hover:bg-blue-700 transition-colors flex-shrink-0 outline-none">
                <i class="fas fa-paper-plane text-sm"></i>
            </button>
        </div>
    </div>

    <script>
    const chatToggleBtn = document.getElementById('chatToggleBtn');
    const chatBox = document.getElementById('chatBox');
    const closeChatBtn = document.getElementById('closeChatBtn');
    const chatInput = document.getElementById('chatInput');
    const sendMessageBtn = document.getElementById('sendMessageBtn');
    const chatMessages = document.getElementById('chatMessages');

    // Mở chatbox và ẩn nút toggle
    chatToggleBtn.addEventListener('click', () => {
        chatBox.classList.remove('hidden');
        chatBox.classList.add('flex');
        chatToggleBtn.classList.add('scale-0'); // Hiệu ứng thu nhỏ nút
        setTimeout(() => chatToggleBtn.classList.add('hidden'), 300);
    });

    // Đóng chatbox và hiện lại nút toggle
    closeChatBtn.addEventListener('click', () => {
        chatBox.classList.add('hidden');
        chatBox.classList.remove('flex');
        chatToggleBtn.classList.remove('hidden');
        setTimeout(() => chatToggleBtn.classList.remove('scale-0'), 10);
    });

    // Hàm xử lý gửi tin nhắn
    function sendMessage() {
        const text = chatInput.value.trim();
        if (text === '') return;

        // 1. Hiển thị tin nhắn của Người dùng (Bên phải)
        const userMsgHtml = `
                <div class="flex items-start gap-2 justify-end">
                    <div class="bg-blue-600 text-white p-2 px-3 rounded-xl rounded-tr-none text-sm shadow-sm max-w-[80%]">
                        ${text}
                    </div>
                </div>
            `;
        chatMessages.insertAdjacentHTML('beforeend', userMsgHtml);

        // Xóa input và cuộn xuống cuối
        chatInput.value = '';
        chatMessages.scrollTop = chatMessages.scrollHeight;

        // 2. Tự động phản hồi (Mô phỏng Shop đang trả lời sau 1 giây)
        setTimeout(() => {
            const shopReplyHtml = `
                    <div class="flex items-start gap-2">
                        <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-[10px] flex-shrink-0 border border-blue-200">Shop</div>
                        <div class="bg-white border border-gray-200 p-2 px-3 rounded-xl rounded-tl-none text-sm text-gray-700 shadow-sm max-w-[80%]">
                            Cảm ơn bạn. Hiện tại các tổng đài viên đang bận, chúng tôi sẽ phản hồi bạn trong chốc lát nhé!
                        </div>
                    </div>
                `;
            chatMessages.insertAdjacentHTML('beforeend', shopReplyHtml);
            chatMessages.scrollTop = chatMessages.scrollHeight; // Cuộn xuống cuối
        }, 1000);
    }

    // Bắt sự kiện click nút gửi
    sendMessageBtn.addEventListener('click', sendMessage);

    // Bắt sự kiện nhấn phím Enter trong ô input
    chatInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            sendMessage();
        }
    });
    </script>
    <div class="bg-gray-900 text-white py-2">
        <div class="container mx-auto px-4 flex justify-between items-center text-xs md:text-sm">
            <div class="font-semibold italic text-blue-400">TTPSHOP - Đẳng cấp thời trang</div>
            <div class="flex items-center gap-4">
                <?php if (isset($_SESSION['user_id'])): ?>
                <span class="text-gray-300">Xin chào, <strong
                        class="text-white"><?php echo $_SESSION['user_name']; ?></strong></span>
                <span>|</span>
                <a class="hover:text-red-400" href="logout.php"><i class="fas fa-sign-out-alt"></i> Thoát</a>
                <?php if ($_SESSION['user_role'] == 'admin'): ?>
                <span>|</span>
                <a class="text-yellow-400 font-bold hover:underline" href="admin_product.php">Quản trị</a>
                <?php endif; ?>
                <?php else: ?>
                <a class="hover:text-gray-300" href="login.php">Đăng nhập</a>
                <span>|</span>
                <a class="hover:text-gray-300" href="register.php">Đăng ký</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <header class="bg-white shadow-md sticky top-0 z-40">
        <div class="container mx-auto px-4 py-4 flex items-center justify-between gap-4">
            <a href="index.php" class="flex items-center gap-2">
                <div class="text-2xl font-bold text-blue-600"><img src="public/images/icon_web.png" alt="home"
                        class="w-30 h-20"></div>
            </a>
            <nav class="hidden lg:flex gap-6 font-semibold text-gray-700">
                <a href="index.php" class="hover:text-blue-600" style="font-size: 20px;">Trang chủ</a>
                <a href="categories.php?MaDanhMuc=2" class="hover:text-blue-600" style="font-size: 20px;">Áo</a>
                <a href="categories.php?MaDanhMuc=1" class="hover:text-blue-600" style="font-size: 20px;">Quần</a>
                <a href="categories.php?MaDanhMuc=3" class="hover:text-blue-600" style="font-size: 20px;">Giày</a>
                <a href="categories.php?MaDanhMuc=4" class="hover:text-blue-600" style="font-size: 20px;">Phụ kiện</a>
            </nav>

            <form action="search.php" method="GET" class="flex-1 max-w-xs relative">
                <input type="text" name="keyword" placeholder="tìm kiếm..."
                    class="w-full px-4 py-2 border rounded-full text-sm focus:border-blue-500 outline-none">
                <button type="submit" class="absolute right-3 top-2 text-gray-400"><i
                        class="fas fa-search"></i></button>
            </form>

            <div class="flex items-center gap-4">
                <button onclick="toggleCart()" class="p-2 hover:bg-gray-100 rounded-full relative outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z">
                        </path>
                    </svg>
                    <?php if ($total_items > 0): ?>
                    <span
                        class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] rounded-full w-5 h-5 flex items-center justify-center font-bold">
                        <?php echo $total_items; ?>
                    </span>
                    <?php endif; ?>
                </button>
            </div>
        </div>
    </header>

    <div class="relative h-[400px] bg-gray-200">
        <img src="public/images/anhdau.jpg" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black/40 flex items-center justify-center text-center text-white p-4">
            <div>
                <h1 class="text-5xl font-bold mb-4">New collection 2026</h1>
                <p class="text-xl mb-6 opacity-90">Nâng tầm phong cách của bạn</p>
                <a href="#products" class="bg-blue-600 px-8 py-3 rounded-full font-bold hover:bg-blue-700">Mua ngay</a>
            </div>
        </div>
    </div>

    <section class="py-12 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="text-2xl font-bold mb-8 text-center uppercase tracking-widest">Danh mục nổi bật</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <?php if ($result_categories): ?>
                <?php while ($cate = $result_categories->fetch_assoc()):
                        $img = ($cate['MaDanhMuc'] == 1) ? 'quan.jpg' : (($cate['MaDanhMuc'] == 2) ? 'ao.jpg' : (($cate['MaDanhMuc'] == 3) ? 'giay.jpg' : 'phukien.jpg'));
                        ?>
                <a href="categories.php?MaDanhMuc=<?php echo $cate['MaDanhMuc']; ?>"
                    class="group relative h-48 rounded-xl overflow-hidden shadow-sm">
                    <img src="public/images/<?php echo $img; ?>"
                        class="w-full h-full object-cover group-hover:scale-110">
                    <div class="absolute inset-0 bg-black/30 group-hover:bg-black/50 flex items-center justify-center">
                        <h3 class="text-white font-bold text-xl"><?php echo $cate['TenDanhMuc']; ?></h3>
                    </div>
                </a>
                <?php endwhile; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section id="products" class="py-16">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold mb-10 text-center">Sản phẩm mới nhất</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                <div class="product-card bg-white rounded-2xl border border-gray-100 overflow-hidden flex flex-col">
                    <div class="relative aspect-[3/4] overflow-hidden">
                        <img src="public/images/<?php echo $row['hinh']; ?>" class="w-full h-full object-cover">
                        <?php if ($row['GiaSanPham'] < 500000): ?>
                        <span
                            class="absolute top-3 left-3 bg-red-500 text-white text-[13px] font-bold px-2 py-1 rounded">Sale
                            36%</span>
                        <?php endif; ?>
                    </div>
                    <div class="p-5 flex-1 flex flex-col">
                        <h3 class="font-bold text-gray-800 mb-2 line-clamp-2 h-12 hover:text-blue-600">
                            <a
                                href="chitiet.php?id=<?php echo $row['MaSanPham']; ?>"><?php echo $row['TenSanPham']; ?></a>
                        </h3>

                        <div class="flex items-center gap-1 mb-3">
                            <div class="flex text-yellow-400 text-[10px]">
                                <?php
                                        $s = round($row['SaoTrungBinh'] ?? 0);
                                        for ($i = 1; $i <= 5; $i++)
                                            echo ($i <= $s) ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>';
                                        ?>
                            </div>
                            <span class="text-[10px] text-gray-400">(<?php echo $row['TongDanhGia'] ?? 0; ?>)</span>
                        </div>

                        <div class="mt-auto">
                            <div class="text-xl font-black text-red-600 mb-4">
                                <?php echo number_format($row['GiaSanPham']); ?>đ</div>
                            <div class="flex gap-2">
                                <a href="chitiet.php?id=<?php echo $row['MaSanPham']; ?>"
                                    class="flex-1 bg-gray-100 text-center py-2 rounded-lg text-sm font-bold hover:bg-gray-200">chi
                                    tiết</a>
                                <a href="xuly_giohang.php?id=<?php echo $row['MaSanPham']; ?>"
                                    class="w-10 bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 flex items-center justify-center">
                                    <i class="fas fa-cart-plus"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
                <?php else: ?>
                <p class="text-center col-span-full text-gray-400">Đang cập nhật sản phẩm...</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <footer class="bg-gray-900 text-white py-12 text-center">
        <p class="opacity-50 text-sm">&copy; 2026 TTPSHOP - all rights reserved.</p>
    </footer>

    <div id="cartOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-[60] hidden transition-opacity"
        onclick="toggleCart()"></div>

    <div id="cartDrawer"
        class="fixed top-0 right-0 w-full sm:w-[400px] h-full bg-white z-[70] transform translate-x-full transition-transform duration-300 ease-in-out flex flex-col shadow-2xl">

        <div class="flex items-center justify-between p-4 border-b">
            <h2 class="text-lg font-bold uppercase">Giỏ hàng (<span
                    class="text-red-600"><?php echo $total_items; ?></span>)</h2>
            <button onclick="toggleCart()" class="text-gray-500 hover:text-red-500 text-xl font-bold outline-none">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto p-4 space-y-4">
            <?php
            $tong_tien = 0;
            if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])):
                foreach ($_SESSION['cart'] as $id => $item):
                    // Lấy dữ liệu từ Session. Chú ý: Cấu trúc key tùy thuộc vào file xuly_giohang.php của bạn thiết lập
                    $hinh = isset($item['hinh']) ? $item['hinh'] : 'default.png'; // Ảnh mặc định nếu thiếu
                    $ten_sp = isset($item['TenSanPham']) ? $item['TenSanPham'] : 'Sản phẩm ' . $id;
                    $gia = isset($item['GiaSanPham']) ? $item['GiaSanPham'] : 0;
                    $soluong = isset($item['soluong']) ? $item['soluong'] : 1;
                    $thanh_tien = $gia * $soluong;
                    $tong_tien += $thanh_tien;
            ?>
            <div class="flex gap-4 border-b pb-4">
                <img src="public/images/<?php echo $hinh; ?>" alt="Product"
                    class="w-20 h-24 object-cover rounded-md border">
                <div class="flex-1 flex flex-col justify-between">
                    <div>
                        <div class="flex justify-between items-start gap-2">
                            <h3 class="font-bold text-sm text-gray-800 line-clamp-2"><?php echo $ten_sp; ?></h3>
                            <a href="cart.php?action=delete&id=<?php echo $id; ?>"
                                class="text-gray-400 hover:text-red-500" title="Xóa">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </div>
                    <div class="flex justify-between items-center mt-2">
                        <div class="flex items-center border rounded-md">
                            <a href="cart.php?action=update&id=<?php echo $id; ?>&change=-1"
                                class="px-2 py-1 text-gray-600 hover:bg-gray-100">-</a>
                            <input type="text" value="<?php echo $soluong; ?>"
                                class="w-8 text-center text-sm outline-none bg-white" readonly>
                            <a href="cart.php?action=update&id=<?php echo $id; ?>&change=1"
                                class="px-2 py-1 text-gray-600 hover:bg-gray-100">+</a>
                        </div>
                        <span class="font-bold text-red-600"><?php echo number_format($gia); ?>đ</span>
                    </div>
                </div>
            </div>
            <?php 
                endforeach; 
            else: 
            ?>
            <div class="flex flex-col items-center justify-center h-full text-gray-400 space-y-4 pt-10">
                <i class="fas fa-shopping-basket text-6xl"></i>
                <p>Giỏ hàng của bạn đang trống</p>
                <button onclick="toggleCart()" class="text-blue-600 font-bold hover:underline">Tiếp tục mua sắm</button>
            </div>
            <?php endif; ?>
        </div>

        <?php if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])): ?>
        <div class="p-4 border-t bg-gray-50 shadow-inner">
            <div class="flex justify-between items-center mb-4 text-lg font-bold">
                <span>Tạm tính:</span>
                <span class="text-red-600"><?php echo number_format($tong_tien); ?>đ</span>
            </div>
            <a href="cart.php"
                class="block w-full bg-red-600 text-white text-center py-3 rounded-lg font-bold hover:bg-red-700 transition uppercase">
                Tiến hành thanh toán
            </a>
        </div>
        <?php endif; ?>
    </div>

    <script>
    function toggleCart() {
        const cartDrawer = document.getElementById('cartDrawer');
        const cartOverlay = document.getElementById('cartOverlay');

        if (cartDrawer.classList.contains('translate-x-full')) {
            // Mở
            cartDrawer.classList.remove('translate-x-full');
            cartOverlay.classList.remove('hidden');
            document.body.style.overflow = 'hidden'; // Khóa cuộn background
        } else {
            // Đóng
            cartDrawer.classList.add('translate-x-full');
            cartOverlay.classList.add('hidden');
            document.body.style.overflow = ''; // Mở lại cuộn background
        }
    }
    </script>
</body>

</html>