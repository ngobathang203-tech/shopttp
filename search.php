<?php
session_start();
require_once "database.php";
$db = new Database();

// 1. lấy từ khóa từ url và làm sạch dữ liệu
$keyword = isset($_GET['keyword']) ? $db->conn->real_escape_string($_GET['keyword']) : '';

if (!empty($keyword)) {
    // truy vấn sản phẩm có tên hoặc mô tả chứa từ khóa
    $sql = "SELECT * FROM product WHERE TenSanPham LIKE '%$keyword%' OR MoTa LIKE '%$keyword%' ORDER BY MaSanPham DESC";
    $result = $db->select($sql);
} else {
    $result = null;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>tìm kiếm: <?php echo htmlspecialchars($keyword); ?> - TTPSHOP</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .product-card:hover { transform: translateY(-5px); }
        * { transition: all 0.3s ease; }
    </style>
</head>

<body class="bg-white text-gray-800">
    <div class="bg-gray-900 text-white py-2 text-xs md:text-sm">
        <div class="container mx-auto px-4 flex justify-between items-center">
            <div class="italic">kết quả tìm kiếm cho: "<?php echo htmlspecialchars($keyword); ?>"</div>
            <div class="flex items-center gap-4">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span>xin chào, <b><?php echo $_SESSION['user_name']; ?></b></span>
                    <span>|</span>
                    <a class="hover:text-red-400" href="logout.php">đăng xuất</a>
                <?php else: ?>
                    <a class="hover:text-gray-300" href="login.php">đăng nhập</a>
                    <span>|</span>
                    <a class="hover:text-gray-300" href="register.php">đăng ký</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <header class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4 flex items-center justify-between gap-8">
            <a href="index.php" class="flex items-center gap-2">
                <img src="public/images/icon_web.png" alt="logo" class="w-16 h-10 object-contain">
                <span class="text-2xl font-black text-blue-600 hidden sm:block">TTPSHOP</span>
            </a>

            <nav class="hidden lg:flex gap-6 font-semibold">
                <a href="index.php" class="hover:text-blue-600">trang chủ</a>
                <a href="categories.php?MaDanhMuc=2" class="hover:text-blue-600">áo</a>
                <a href="categories.php?MaDanhMuc=1" class="hover:text-blue-600">quần</a>
                <a href="categories.php?MaDanhMuc=3" class="hover:text-blue-600">giày</a>
                <a href="categories.php?MaDanhMuc=4" class="hover:text-blue-600">phụ kiện</a>
            </nav>

            <form action="search.php" method="GET" class="flex-1 max-w-md relative">
                <input type="text" name="keyword" value="<?php echo htmlspecialchars($keyword); ?>" 
                       class="w-full px-4 py-2 border rounded-full outline-none focus:border-blue-600" required>
                <button type="submit" class="absolute right-4 top-2 text-gray-400 hover:text-blue-600">
                    <i class="fas fa-search"></i>
                </button>
            </form>
        </div>
    </header>

    <main class="container mx-auto px-4 py-12">
        <div class="mb-10">
            <h2 class="text-3xl font-bold">kết quả tìm kiếm</h2>
            <p class="text-gray-500 mt-2">tìm thấy <?php echo ($result) ? $result->num_rows : 0; ?> sản phẩm phù hợp.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="product-card bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden flex flex-col">
                        <div class="relative aspect-[3/4] overflow-hidden bg-gray-50">
                            <img src="public/images/<?php echo $row['hinh']; ?>" class="w-full h-full object-cover">
                        </div>
                        
                        <div class="p-5 flex-1 flex flex-col">
                            <h3 class="font-bold text-gray-800 mb-2 line-clamp-2 h-12">
                                <a href="chitiet.php?id=<?php echo $row['MaSanPham']; ?>" class="hover:text-blue-600 italic">
                                    <?php echo $row['TenSanPham']; ?>
                                </a>
                            </h3>

                            <div class="flex items-center gap-1 mb-3">
                                <div class="flex text-yellow-400 text-[10px]">
                                    <?php 
                                    $s = round($row['SaoTrungBinh']);
                                    for($i=1; $i<=5; $i++) echo ($i<=$s)?'<i class="fas fa-star"></i>':'<i class="far fa-star"></i>';
                                    ?>
                                </div>
                                <span class="text-[10px] text-gray-400">(<?php echo $row['TongDanhGia']; ?>)</span>
                            </div>

                            <div class="mt-auto">
                                <div class="text-xl font-black text-red-600 mb-4"><?php echo number_format($row['GiaSanPham']); ?>đ</div>
                                <a href="chitiet.php?id=<?php echo $row['MaSanPham']; ?>" 
                                   class="block w-full bg-gray-900 text-white text-center py-2 rounded-lg text-sm font-bold hover:bg-black transition">
                                    xem chi tiết
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-span-full py-20 text-center">
                    <i class="fas fa-search text-6xl text-gray-200 mb-4"></i>
                    <p class="text-gray-400 text-lg">không tìm thấy sản phẩm nào với từ khóa "<b><?php echo htmlspecialchars($keyword); ?></b>"</p>
                    <a href="index.php" class="mt-4 inline-block text-blue-600 font-bold hover:underline">quay về trang chủ</a>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer class="bg-gray-900 text-white py-10 text-center">
        <p class="opacity-50">&copy; 2026 TTPSHOP. tất cả quyền được bảo lưu.</p>
    </footer>
</body>
</html>