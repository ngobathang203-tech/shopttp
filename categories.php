<?php
session_start();
require_once "database.php";
$db = new Database();

// 1. lấy mã danh mục từ url
$MaDanhMuc = isset($_GET['MaDanhMuc']) ? intval($_GET['MaDanhMuc']) : 0;

// 2. truy vấn lấy tên danh mục để làm tiêu đề động
$sql_cate = "SELECT TenDanhMuc FROM categrories WHERE MaDanhMuc = $MaDanhMuc";
$res_cate = $db->select($sql_cate);
if ($res_cate && $res_cate->num_rows > 0) {
    $row_cate = $res_cate->fetch_assoc();
    $TenDanhMuc = $row_cate['TenDanhMuc'];
} else {
    $TenDanhMuc = "tất cả sản phẩm";
}

// 3. truy vấn sản phẩm theo mã danh mục (nếu mã = 0 thì lấy tất cả)
$sql = ($MaDanhMuc > 0) 
    ? "SELECT * FROM product WHERE MaDanhMuc = $MaDanhMuc ORDER BY MaSanPham DESC" 
    : "SELECT * FROM product ORDER BY MaSanPham DESC";
$result = $db->select($sql);
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <link rel="icon" href="./public/images/icon_web.png" type="image/icon type">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $TenDanhMuc; ?> - TTPSHOP</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    .product-card:hover {
        transform: translateY(-5px);
    }

    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    * {
        transition: all 0.3s ease;
    }
    </style>
</head>

<body class="bg-white">
    <div class="bg-gray-900 text-white py-2">
        <div class="container mx-auto px-4 flex justify-between items-center text-sm">
            <div class="font-semibold italic text-blue-400">TTPSHOP - <?php echo $TenDanhMuc; ?></div>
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

            <nav class="hidden md:flex gap-8 font-bold text-gray-700">
                <a href="index.php" class="hover:text-blue-600">trang chủ</a>
                <a href="categories.php?MaDanhMuc=2"
                    class="<?php echo $MaDanhMuc==2?'text-blue-600':''; ?> hover:text-blue-600">áo</a>
                <a href="categories.php?MaDanhMuc=1"
                    class="<?php echo $MaDanhMuc==1?'text-blue-600':''; ?> hover:text-blue-600">quần</a>
                <a href="categories.php?MaDanhMuc=3"
                    class="<?php echo $MaDanhMuc==3?'text-blue-600':''; ?> hover:text-blue-600">giày</a>
                <a href="categories.php?MaDanhMuc=4"
                    class="<?php echo $MaDanhMuc==4?'text-blue-600':''; ?> hover:text-blue-600">phụ kiện</a>
            </nav>

            <form action="search.php" method="GET" class="flex-1 max-w-xs relative">
                <input type="text" name="keyword" placeholder="tìm kiếm..."
                    class="w-full px-4 py-2 border rounded-full text-sm outline-none focus:border-blue-600">
                <button type="submit" class="absolute right-3 top-2 text-gray-400"><i
                        class="fas fa-search"></i></button>
            </form>
        </div>
    </header>

    <div class="bg-blue-600 py-16 text-white text-center">
        <h1 class="text-5xl font-black uppercase mb-3 tracking-tighter"><?php echo $TenDanhMuc; ?></h1>
        <p class="opacity-80 italic">đẳng cấp thời trang, khẳng định cá tính</p>
    </div>

    <section class="py-16">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                <div
                    class="product-card bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex flex-col">
                    <div class="relative aspect-[3/4] overflow-hidden group">
                        <img src="public/images/<?php echo $row['hinh']; ?>" alt="<?php echo $row['TenSanPham']; ?>"
                            class="w-full h-full object-cover group-hover:scale-110" />
                    </div>

                    <div class="p-5 flex-1 flex flex-col">
                        <h3 class="font-bold text-gray-800 mb-2 line-clamp-2 h-12">
                            <a href="chitiet.php?id=<?php echo $row['MaSanPham']; ?>" class="hover:text-blue-600">
                                <?php echo $row['TenSanPham']; ?>
                            </a>
                        </h3>

                        <div class="flex items-center gap-1 mb-4">
                            <div class="flex text-yellow-400 text-[10px]">
                                <?php 
                                        $s = round($row['SaoTrungBinh']);
                                        for($i=1; $i<=5; $i++) echo ($i<=$s)?'<i class="fas fa-star"></i>':'<i class="far fa-star"></i>';
                                        ?>
                            </div>
                            <span class="text-[10px] text-gray-400">(<?php echo $row['TongDanhGia']; ?>)</span>
                        </div>

                        <div class="mt-auto">
                            <div class="text-2xl font-black text-red-600 mb-5">
                                <?php echo number_format($row['GiaSanPham']); ?>đ
                            </div>

                            <div class="flex gap-2">
                                <a href="chitiet.php?id=<?php echo $row['MaSanPham']; ?>"
                                    class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 py-2.5 rounded-lg text-center font-bold text-xs uppercase tracking-wider">
                                    chi tiết
                                </a>
                                <button
                                    class="w-12 bg-blue-600 hover:bg-blue-700 text-white py-2.5 rounded-lg flex items-center justify-center transition">
                                    <i class="fas fa-cart-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
                <?php else: ?>
                <div class="col-span-full py-20 text-center">
                    <i class="fas fa-box-open text-6xl text-gray-200 mb-4"></i>
                    <p class="text-gray-400 text-lg">danh mục này hiện chưa có sản phẩm nào.</p>
                    <a href="index.php" class="mt-4 inline-block text-blue-600 hover:underline">về trang chủ xem sản
                        phẩm khác</a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <footer class="bg-gray-900 text-white py-10 text-center">
        <p class="opacity-50 text-sm">&copy; 2026 TTPSHOP. tất cả quyền được bảo lưu.</p>
    </footer>
</body>

</html>