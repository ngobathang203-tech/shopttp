<?php
// 1. kiểm tra quyền admin
session_start();
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

require_once "database.php";
$db = new Database();

// 2. xử lý xóa sản phẩm
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $db->execute("DELETE FROM product WHERE MaSanPham = $id");
    header("Location: admin_product.php");
    exit();
}

// 3. xử lý thêm/sửa sản phẩm
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = isset($_POST['productId']) ? intval($_POST['productId']) : 0;
    
    // Sử dụng real_escape_string để tránh lỗi khi tên/mô tả có chứa dấu nháy đơn (')
    $ten = $db->conn->real_escape_string($_POST['productName']);
    $gia = intval($_POST['productPrice']);
    $mota = $db->conn->real_escape_string($_POST['productDescription']);
    $danhmuc = intval($_POST['productCategory']);
    
    // xử lý hình ảnh
    $hinh = $_POST['currentImage']; // mặc định giữ ảnh cũ
    
    // Nếu có upload file mới
    if (isset($_FILES['productImage']) && !empty($_FILES['productImage']['name'])) {
        // Thêm time() để tên ảnh không bị trùng lặp khi up cùng 1 ảnh nhiều lần
        $hinh = time() . '_' . $_FILES['productImage']['name'];
        move_uploaded_file($_FILES['productImage']['tmp_name'], "public/images/" . $hinh);
    } elseif ($id == 0 && empty($hinh)) {
        // Nếu thêm mới mà không chọn ảnh, gán ảnh mặc định
        $hinh = 'default.png'; 
    }

    if ($id > 0) {
        // cập nhật
        $sql = "UPDATE product SET TenSanPham='$ten', GiaSanPham='$gia', hinh='$hinh', MoTa='$mota', MaDanhMuc='$danhmuc' WHERE MaSanPham=$id";
    } else {
        // thêm mới
        $sql = "INSERT INTO product (TenSanPham, GiaSanPham, hinh, MoTa, MaDanhMuc) VALUES ('$ten', '$gia', '$hinh', '$mota', '$danhmuc')";
    }
    
    $db->execute($sql);
    header("Location: admin_product.php");
    exit();
}

// 4. lấy danh sách sản phẩm và danh mục
$products = $db->select("SELECT p.*, c.TenDanhMuc FROM product p JOIN categrories c ON p.MaDanhMuc = c.MaDanhMuc ORDER BY MaSanPham DESC");
$categories = $db->select("SELECT * FROM categrories");
$categories_list = [];
if ($categories) {
    while($cat = $categories->fetch_assoc()) { 
        $categories_list[] = $cat; 
    }
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>quản trị - TTP Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gray-100">
    <header class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4 flex items-center justify-between">
            <h1 class="text-2xl font-bold text-blue-600"><i class="fas fa-user-shield mr-2"></i>TTP Admin</h1>
            <div class="flex items-center space-x-4">
                <span class="text-gray-700">chào, <strong><?php echo $_SESSION['user_name']; ?></strong></span>
                <a href="index.php" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">xem
                    website</a>
                <a href="logout.php" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition">đăng
                    xuất</a>
            </div>
        </div>
    </header>

    <div class="flex">
        <aside class="w-64 bg-gray-800 text-white min-h-screen">
            <nav class="p-4 space-y-2">
                <a href="admin_product.php" class="flex items-center space-x-3 p-3 rounded-lg bg-blue-600"><i
                        class="fas fa-box"></i><span>quản lý sản phẩm</span></a>
                <a href="admin_categories.php"
                    class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-700 transition"><i
                        class="fas fa-list-alt"></i><span>danh mục</span></a>
            </nav>
        </aside>

        <main class="flex-1 p-8">
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800"><i class="fas fa-box mr-2"></i>danh sách sản phẩm</h2>
                    <button onclick="openAddModal()"
                        class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition font-semibold">
                        <i class="fas fa-plus mr-2"></i>thêm sản phẩm
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b-2 border-gray-200">
                            <tr>
                                <th class="p-3 text-left">ID</th>
                                <th class="p-3 text-left">hình</th>
                                <th class="p-3 text-left">tên sản phẩm</th>
                                <th class="p-3 text-left">danh mục</th>
                                <th class="p-3 text-left">giá</th>
                                <th class="p-3 text-center">thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($products): while($row = $products->fetch_assoc()): ?>
                            <tr class="border-b hover:bg-gray-50 transition">
                                <td class="p-3">#<?php echo $row['MaSanPham']; ?></td>
                                <td class="p-3"><img src="public/images/<?php echo $row['hinh']; ?>"
                                        class="w-16 h-16 object-cover rounded-lg border"></td>
                                <td class="p-3 font-medium"><?php echo $row['TenSanPham']; ?></td>
                                <td class="p-3"><span
                                        class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm"><?php echo $row['TenDanhMuc']; ?></span>
                                </td>
                                <td class="p-3 font-semibold text-red-600">
                                    <?php echo number_format($row['GiaSanPham']); ?>đ</td>
                                <td class="p-3">
                                    <div class="flex justify-center gap-2">
                                        <button
                                            onclick="openEditModal(<?php echo htmlspecialchars(json_encode($row)); ?>)"
                                            class="bg-blue-500 text-white px-3 py-2 rounded hover:bg-blue-600"><i
                                                class="fas fa-edit"></i></button>
                                        <a href="admin_product.php?delete=<?php echo $row['MaSanPham']; ?>"
                                            onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')"
                                            class="bg-red-500 text-white px-3 py-2 rounded hover:bg-red-600 flex items-center"><i
                                                class="fas fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <div id="productModal"
        class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg max-w-2xl w-full p-6">
            <h2 id="modalTitle" class="text-2xl font-bold mb-6">thêm sản phẩm</h2>
            <form action="admin_product.php" method="POST" enctype="multipart/form-data" class="space-y-4">
                <input type="hidden" name="productId" id="productId" value="0">
                <input type="hidden" name="currentImage" id="currentImage" value="">

                <div>
                    <label class="block font-semibold mb-1">tên sản phẩm *</label>
                    <input type="text" name="productName" id="productName" required
                        class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-500">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold mb-1">danh mục *</label>
                        <select name="productCategory" id="productCategory" required
                            class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-500">
                            <?php foreach($categories_list as $cat): ?>
                            <option value="<?php echo $cat['MaDanhMuc']; ?>"><?php echo $cat['TenDanhMuc']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">giá (vnđ) *</label>
                        <input type="number" name="productPrice" id="productPrice" required
                            class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-500">
                    </div>
                </div>
                <div>
                    <label class="block font-semibold mb-1">hình ảnh (tải lên file)</label>
                    <input type="file" name="productImage" id="productImage"
                        class="w-full border p-2 rounded focus:outline-none focus:border-blue-500">
                    <p id="imageHelper" class="text-xs text-gray-500 mt-1 hidden">Bỏ trống nếu muốn giữ nguyên ảnh cũ.
                    </p>
                </div>
                <div>
                    <label class="block font-semibold mb-1">mô tả</label>
                    <textarea name="productDescription" id="productDescription" rows="3"
                        class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-500"></textarea>
                </div>
                <div class="flex gap-4 pt-4">
                    <button type="submit"
                        class="flex-1 bg-blue-600 text-white py-3 rounded-lg font-bold hover:bg-blue-700 transition">lưu
                        sản phẩm</button>
                    <button type="button" onclick="closeModal()"
                        class="flex-1 bg-gray-300 py-3 rounded-lg font-bold hover:bg-gray-400 transition">hủy</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    function openAddModal() {
        document.getElementById('modalTitle').innerText = 'thêm sản phẩm mới';
        document.getElementById('productId').value = '0';
        document.getElementById('currentImage').value = '';

        document.getElementById('productName').value = '';
        document.getElementById('productPrice').value = '';
        document.getElementById('productDescription').value = '';

        // Xoá sạch cả ô file và select box khi nhấn nút "Thêm"
        document.getElementById('productImage').value = '';
        document.getElementById('imageHelper').classList.add('hidden'); // Ẩn thông báo ảnh cũ

        if (document.getElementById('productCategory').options.length > 0) {
            document.getElementById('productCategory').selectedIndex = 0;
        }

        document.getElementById('productModal').classList.remove('hidden');
    }

    function openEditModal(product) {
        document.getElementById('modalTitle').innerText = 'chỉnh sửa sản phẩm';
        document.getElementById('productId').value = product.MaSanPham;
        document.getElementById('currentImage').value = product.hinh;

        document.getElementById('productName').value = product.TenSanPham;
        document.getElementById('productPrice').value = product.GiaSanPham;
        document.getElementById('productCategory').value = product.MaDanhMuc;
        document.getElementById('productDescription').value = product.MoTa;

        // Reset ô chọn file và hiện thông báo nhắc nhở ảnh cũ
        document.getElementById('productImage').value = '';
        document.getElementById('imageHelper').classList.remove('hidden');

        document.getElementById('productModal').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('productModal').classList.add('hidden');
    }
    </script>
</body>

</html>