<?php
require_once "database.php";
$db = new Database();

$swal_script = ""; // biến để chứa script thông báo

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Lấy dữ liệu và loại bỏ khoảng trắng thừa
    $fullname = $db->conn->real_escape_string(trim($_POST['fullname']));
    $email = $db->conn->real_escape_string(trim($_POST['email']));
    $address = $db->conn->real_escape_string(trim($_POST['address'])); // Lấy thêm địa chỉ từ form
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm-password'];

    // Kiểm tra xem có trường nào bị bỏ trống không (bao gồm cả địa chỉ)
    if (empty($fullname) || empty($email) || empty($address) || empty($password)) {
        $swal_script = "Swal.fire('Thất bại', 'Vui lòng nhập đầy đủ thông tin (Họ tên, Email, Địa chỉ, Mật khẩu)!', 'warning');";
    }
    // Kiểm tra mật khẩu xác nhận
    elseif ($password !== $confirm_password) {
        $swal_script = "Swal.fire('Thất bại', 'Mật khẩu xác nhận không khớp!', 'error');";
    } else {
        // Kiểm tra email tồn tại
        $checkEmail = $db->select("SELECT * FROM user WHERE email = '$email'");
        if ($checkEmail && $checkEmail->num_rows > 0) {
            $swal_script = "Swal.fire('Lỗi', 'Email này đã được sử dụng!', 'warning');";
        } else {
            // Thêm địa chỉ ($address) vào câu lệnh INSERT thay vì chữ 'chưa cập nhật'
            $sql = "INSERT INTO user (TenNguoiDung, email, matkhau, quyen, diachi) 
                    VALUES ('$fullname', '$email', '$password', 'user', '$address')";
            
            if ($db->execute($sql)) {
                $swal_script = "
                    Swal.fire({
                        title: 'Thành công!',
                        text: 'Đăng ký hoàn tất. Bạn sẽ được chuyển đến trang đăng nhập.',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = 'login.php';
                    });
                ";
            } else {
                $swal_script = "Swal.fire('Lỗi', 'Có lỗi xảy ra trong quá trình lưu dữ liệu.', 'error');";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <link rel="icon" href="./public/images/icon_web.png" type="image/icon type">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>đăng ký - TTP Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
        background: linear-gradient(135deg, #0056b3, #f39c12);
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    .register-container {
        background-color: #ffffff;
        padding: 40px 30px;
        border-radius: 10px;
        box-shadow: 0 15px 25px rgba(0, 0, 0, 0.2);
        width: 100%;
        max-width: 450px;
    }

    .input-group {
        margin-bottom: 20px;
        position: relative;
    }

    .input-group label {
        display: block;
        margin-bottom: 8px;
        color: #555555;
        font-size: 14px;
        font-weight: 500;
    }

    .input-group input {
        width: 100%;
        padding: 12px;
        border: 1px solid #cccccc;
        border-radius: 6px;
    }

    .toggle-password {
        position: absolute;
        right: 12px;
        top: 38px;
        cursor: pointer;
        color: #888888;
    }

    .register-btn {
        width: 100%;
        padding: 14px;
        background-color: #0056b3;
        border: none;
        border-radius: 6px;
        color: white;
        font-weight: bold;
        cursor: pointer;
        transition: background 0.3s;
    }
    </style>
</head>

<body>
    <div class="flex-grow flex justify-center items-center mt-28 mb-10 px-4">
        <div class="register-container">
            <h2 class="font-bold text-2xl text-center mb-6 text-gray-800">Đăng Ký</h2>

            <form action="register.php" method="POST">
                <div class="input-group">
                    <label for="fullname">Họ và tên</label>
                    <input type="text" id="fullname" name="fullname" placeholder="Nhập họ và tên của bạn" required>
                </div>
                <div class="input-group">
                    <label for="email">Email hoặc Số điện thoại</label>
                    <input type="text" id="email" name="email" placeholder="Nhập email hoặc SĐT" required>
                </div>
                <div class="input-group">
                    <label for="address">Địa chỉ</label>
                    <input type="text" id="address" name="address" placeholder="Nhập địa chỉ của bạn" required>
                </div>
                <div class="input-group">
                    <label for="password">Mật khẩu</label>
                    <input type="password" id="password" name="password" placeholder="Tạo mật khẩu" required>
                </div>
                <div class="input-group">
                    <label for="confirm-password">Xác nhận mật khẩu</label>
                    <input type="password" id="confirm-password" name="confirm-password" placeholder="Nhập lại mật khẩu"
                        required>
                </div>

                <div class="flex items-center mb-6 text-sm text-gray-600">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="agree" class="mr-2" required>
                        Tôi đồng ý với các <a href="#" class="text-blue-600 ml-1 hover:underline">Điều khoản dịch vụ</a>
                    </label>
                </div>

                <button type="submit" class="register-btn">Đăng Ký</button>

                <div class="text-center mt-6 text-sm text-gray-600">
                    Đã có tài khoản? <a href="login.php" class="text-orange-500 font-bold hover:underline">Đăng nhập
                        ngay</a>
                </div>
            </form>
        </div>
    </div>

    <script>
    // Chèn script từ PHP vào đây
    <?php echo $swal_script; ?>

    // Script ẩn hiện mật khẩu của bạn
    const togglePasswords = document.querySelectorAll('.toggle-password');
    togglePasswords.forEach(toggle => {
        toggle.addEventListener('click', function() {
            const input = this.previousElementSibling;
            const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
            input.setAttribute('type', type);
        });
    });
    </script>
</body>

</html>