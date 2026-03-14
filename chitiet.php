<?php
session_start();
require_once "database.php";
$db = new Database();

// 1. lấy id sản phẩm từ url
$id = isset($_GET['id']) ? intval($_GET['id']) : null;

if (!$id) {
    echo "id sản phẩm không hợp lệ.";
    exit;
}

// 2. xử lý gửi bình luận (khi người dùng nhấn nút gửi)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_review'])) {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }

    $idUser = $_SESSION['user_id'];
    $noidung = $db->conn->real_escape_string($_POST['noidung']);
    $sosao = intval($_POST['sosao']);

    // bước a: lưu bình luận mới vào bảng review
    $sql_ins = "INSERT INTO review (MaSanPham, IdNguoiDung, NoiDung, SoSao, NgayBinhLuan) 
                VALUES ($id, $idUser, '$noidung', $sosao, NOW())";

    if ($db->execute($sql_ins)) {
        // bước b: tính toán lại điểm trung bình từ bảng review
        $sql_calc = "SELECT AVG(SoSao) as avg_star, COUNT(*) as total FROM review WHERE MaSanPham = $id";
        $res_calc = $db->select($sql_calc)->fetch_assoc();

        // ép kiểu float và làm tròn 1 chữ số thập phân
        $new_avg = round((float) $res_calc['avg_star'], 1);
        $new_total = $res_calc['total'];

        // bước c: cập nhật ngược lại bảng product
// hãy chắc chắn cột SaoTrungBinh trong DB là kiểu FLOAT
        $db->execute("UPDATE product SET SaoTrungBinh = $new_avg, TongDanhGia = $new_total WHERE MaSanPham = $id");

        header("Location: chitiet.php?id=$id");
        exit();
    }
}

// 3. lấy thông tin sản phẩm (join với danh mục để lấy tên loại)
$sql_sp = "SELECT p.*, c.TenDanhMuc FROM product p 
           JOIN categrories c ON p.MaDanhMuc = c.MaDanhMuc 
           WHERE p.MaSanPham = $id";
$res_sp = $db->select($sql_sp);
$row = ($res_sp && $res_sp->num_rows > 0) ? $res_sp->fetch_assoc() : die("sản phẩm không tồn tại.");

// 4. lấy danh sách bình luận (join với bảng user để lấy tên người đăng)
$sql_rev = "SELECT r.*, u.TenNguoiDung FROM review r 
            JOIN user u ON r.IdNguoiDung = u.IdNguoiDung 
            WHERE r.MaSanPham = $id ORDER BY r.NgayBinhLuan DESC";
$list_reviews = $db->select($sql_rev);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $row['TenSanPham']; ?> - TTP Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gray-50">
    <header class="bg-white shadow-sm py-4 mb-6">
        <div class="container mx-auto px-4 flex justify-between items-center">
            <a href="index.php" class="text-2xl font-bold text-blue-600 italic">TTPSHOP</a>
            <div class="flex items-center gap-4 text-sm text-gray-500">
                <?php if (isset($_SESSION['user_name'])): ?>
                    <span>chào, <b><?php echo $_SESSION['user_name']; ?></b></span>
                <?php endif; ?>
                <a href="index.php" class="hover:text-blue-600">quay lại cửa hàng</a>
            </div>
        </div>
    </header>

    <main class="container mx-auto px-4">
        <div
            class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex flex-col md:flex-row mb-12">
            <div class="md:w-1/2 p-6 bg-gray-50 flex items-center justify-center">
                <img src="public/images/<?php echo $row['hinh']; ?>"
                    class="max-h-[500px] object-contain rounded-xl shadow-md">
            </div>
            <div class="md:w-1/2 p-10">
                <p class="text-blue-600 font-bold uppercase text-xs mb-2"><?php echo $row['TenDanhMuc']; ?></p>
                <h1 class="text-4xl font-bold text-gray-900 mb-4"><?php echo $row['TenSanPham']; ?></h1>

                <div class="flex items-center gap-3 mb-6">
                    <div class="flex text-yellow-400">
                        <?php
                        $rating = (float) $row['SaoTrungBinh']; // ví dụ: 1.5
                        for ($i = 1; $i <= 5; $i++) {
                            if ($i <= $rating) {
                                // vẽ sao nguyên (đầy)
                                echo '<i class="fas fa-star"></i>';
                            } elseif ($i - 0.5 <= $rating) {
                                // vẽ sao nửa (nếu điểm là .5)
                                echo '<i class="fas fa-star-half-alt"></i>';
                            } else {
                                // vẽ sao rỗng
                                echo '<i class="far fa-star"></i>';
                            }
                        }
                        ?>
                    </div>
                    <span class="text-gray-900 font-bold ml-1"><?php echo number_format($rating, 1); ?></span>
                    <span class="text-gray-400 text-sm">(<?php echo $row['TongDanhGia']; ?> lượt đánh giá)</span>
                </div>

                <div class="text-4xl font-bold text-red-600 mb-8"><?php echo number_format($row['GiaSanPham']); ?>đ
                </div>
                <div class="bg-gray-50 p-4 rounded-lg border-l-4 border-blue-500 mb-8 italic text-gray-600">
                    <?php echo nl2br($row['MoTa']); ?>
                </div>

                <a href="xuly_giohang.php?id=<?php echo $row['MaSanPham']; ?>"
                    class="w-10 bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 flex items-center justify-center">
                    <i class="fas fa-cart-plus"></i>
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10 border-t pt-10">
            <div class="lg:col-span-1">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <h3 class="text-xl font-bold mb-6">để lại đánh giá</h3>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <form action="" method="POST" class="space-y-4">
                            <div>
                                <label class="block text-sm font-semibold mb-2">chọn số sao:</label>
                                <select name="sosao" class="w-full border rounded-lg p-2 bg-gray-50">
                                    <option value="5">⭐⭐⭐⭐⭐ (5 sao)</option>
                                    <option value="4">⭐⭐⭐⭐ (4 sao)</option>
                                    <option value="3">⭐⭐⭐ (3 sao)</option>
                                    <option value="2">⭐⭐ (2 sao)</option>
                                    <option value="1">⭐ (1 sao)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold mb-2">nội dung bình luận:</label>
                                <textarea name="noidung" rows="4" required placeholder="bạn thấy sản phẩm này thế nào?"
                                    class="w-full border rounded-lg p-3 bg-gray-50 outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                            </div>
                            <button type="submit" name="submit_review"
                                class="w-full bg-gray-900 text-white py-3 rounded-lg font-bold hover:bg-black">gửi
                                ngay</button>
                        </form>
                    <?php else: ?>
                        <div class="text-center py-6 bg-yellow-50 rounded-xl border border-dashed border-yellow-300">
                            <p class="text-sm text-yellow-700">bạn cần <b>đăng nhập</b> để có thể gửi bình luận.</p>
                            <a href="login.php" class="text-blue-600 font-bold hover:underline">đến trang đăng nhập</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-6">
                <h3 class="text-xl font-bold">khách hàng nhận xét (<?php echo $list_reviews->num_rows; ?>)</h3>

                <?php if ($list_reviews->num_rows > 0): ?>
                    <?php while ($rev = $list_reviews->fetch_assoc()): ?>
                        <div class="bg-white p-6 rounded-2xl border border-gray-100">
                            <div class="flex justify-between items-center mb-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-gray-200 flex items-center justify-center rounded-full font-bold">
                                        <?php echo substr($rev['TenNguoiDung'], 0, 1); ?>
                                    </div>
                                    <div>
                                        <h4 class="font-bold"><?php echo $rev['TenNguoiDung']; ?></h4>
                                        <div class="flex text-yellow-400 text-xs">
                                            <?php for ($j = 1; $j <= 5; $j++)
                                                echo ($j <= $rev['SoSao']) ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>'; ?>
                                        </div>
                                    </div>
                                </div>
                                <span
                                    class="text-xs text-gray-400 italic"><?php echo date('d/m/Y', strtotime($rev['NgayBinhLuan'])); ?></span>
                            </div>
                            <p class="text-gray-600">"<?php echo $rev['NoiDung']; ?>"</p>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="text-gray-400 italic">chưa có bình luận nào cho sản phẩm này.</p>
                <?php endif; ?>
            </div>
        </div>
    </main>
    <footer class="bg-gray-900 text-white py-10 text-center mt-20">
        <p>&copy; 2026 TTP Shop. tất cả quyền được bảo lưu.</p>
    </footer>
</body>

</html>