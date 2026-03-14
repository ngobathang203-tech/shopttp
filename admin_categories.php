<?php
// 1. kiểm tra quyền admin
session_start();
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

require_once "database.php";
$db = new Database();

// 2. xử lý xóa danh mục
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    // lưu ý: nếu có sản phẩm thuộc danh mục này, câu lệnh xóa có thể bị lỗi do ràng buộc khóa ngoại (fk_sp_dm)
    $db->execute("DELETE FROM categrories WHERE MaDanhMuc = $id");
    header("Location: admin_categories.php");
    exit();
}

// 3. xử lý thêm/sửa danh mục
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = isset($_POST['catId']) ? intval($_POST['catId']) : 0;
    $ten = $db->conn->real_escape_string($_POST['catName']);
    $mota = $db->conn->real_escape_string($_POST['catDescription']);

    if ($id > 0) {
        // cập nhật danh mục đã có
        $sql = "UPDATE categrories SET TenDanhMuc='$ten', MoTa='$mota' WHERE MaDanhMuc=$id";
    } else {
        // thêm danh mục mới
        $sql = "INSERT INTO categrories (TenDanhMuc, MoTa) VALUES ('$ten', '$mota')";
    }
    
    $db->execute($sql);
    header("Location: admin_categories.php");
    exit();
}

// 4. lấy danh sách danh mục
$categories = $db->select("SELECT * FROM categrories ORDER BY MaDanhMuc DESC");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>quản lý danh mục - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <header class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4 flex items-center justify-between">
            <h1 class="text-2xl font-bold text-blue-600"><i class="fas fa-user-shield mr-2"></i>TTP Admin</h1>
            <div class="flex items-center space-x-4">
                <span class="text-gray-700">chào, <strong><?php echo $_SESSION['user_name']; ?></strong></span>
                <a href="index.php" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">xem website</a>
            </div>
        </div>
    </header>

    <div class="flex">
        <aside class="w-64 bg-gray-800 text-white min-h-screen">
            <nav class="p-4 space-y-2">
                <a href="admin_product.php" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-700 transition"><i class="fas fa-box"></i><span>quản lý sản phẩm</span></a>
                <a href="admin_categories.php" class="flex items-center space-x-3 p-3 rounded-lg bg-blue-600"><i class="fas fa-list-alt"></i><span>danh mục</span></a>
            </nav>
        </aside>

        <main class="flex-1 p-8">
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800"><i class="fas fa-list-alt mr-2"></i>danh sách danh mục</h2>
                    <button onclick="openAddModal()" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition font-semibold">
                        <i class="fas fa-plus mr-2"></i>thêm danh mục
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b-2 border-gray-200">
                            <tr>
                                <th class="p-3 text-left">mã</th>
                                <th class="p-3 text-left">tên danh mục</th>
                                <th class="p-3 text-left">mô tả</th>
                                <th class="p-3 text-center">thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $categories->fetch_assoc()): ?>
                            <tr class="border-b hover:bg-gray-50 transition">
                                <td class="p-3 font-mono text-gray-500">#<?php echo $row['MaDanhMuc']; ?></td>
                                <td class="p-3 font-bold text-blue-600"><?php echo $row['TenDanhMuc']; ?></td>
                                <td class="p-3 text-gray-600 italic text-sm"><?php echo $row['MoTa']; ?></td>
                                <td class="p-3">
                                    <div class="flex justify-center gap-2">
                                        <button onclick='openEditModal(<?php echo json_encode($row); ?>)' class="bg-blue-500 text-white px-3 py-2 rounded hover:bg-blue-600"><i class="fas fa-edit"></i></button>
                                        <a href="admin_categories.php?delete=<?php echo $row['MaDanhMuc']; ?>" 
                                           onclick="return confirm('lưu ý: nếu xóa danh mục có sản phẩm, bạn phải xóa sản phẩm trước. bạn vẫn muốn xóa?')" 
                                           class="bg-red-500 text-white px-3 py-2 rounded hover:bg-red-600 flex items-center">
                                           <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <div id="catModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg max-w-lg w-full p-6 shadow-2xl">
            <h2 id="modalTitle" class="text-2xl font-bold mb-6 text-gray-800">thêm danh mục mới</h2>
            <form action="admin_categories.php" method="POST" class="space-y-4">
                <input type="hidden" name="catId" id="catId">
                
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">tên danh mục *</label>
                    <input type="text" name="catName" id="catName" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">mô tả danh mục</label>
                    <textarea name="catDescription" id="catDescription" rows="4" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"></textarea>
                </div>

                <div class="flex gap-4 pt-4">
                    <button type="submit" class="flex-1 bg-blue-600 text-white py-3 rounded-lg font-bold hover:bg-blue-700 transition">lưu danh mục</button>
                    <button type="button" onclick="closeModal()" class="flex-1 bg-gray-300 py-3 rounded-lg hover:bg-gray-400 transition">hủy</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openAddModal() {
            document.getElementById('modalTitle').innerText = 'thêm danh mục mới';
            document.getElementById('catId').value = '';
            document.getElementById('catName').value = '';
            document.getElementById('catDescription').value = '';
            document.getElementById('catModal').classList.remove('hidden');
        }

        function openEditModal(cat) {
            document.getElementById('modalTitle').innerText = 'chỉnh sửa danh mục';
            document.getElementById('catId').value = cat.MaDanhMuc;
            document.getElementById('catName').value = cat.TenDanhMuc;
            document.getElementById('catDescription').value = cat.MoTa;
            document.getElementById('catModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('catModal').classList.add('hidden');
        }
    </script>
</body>
</html>