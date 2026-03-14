<?php
session_start();
require_once "database.php";
$db = new Database();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // bảo mật: chống sql injection
    $email = $db->conn->real_escape_string($email);
    $password = $db->conn->real_escape_string($password);

    // truy vấn kiểm tra tài khoản (email hoặc tên đăng nhập)
    $sql = "SELECT * FROM user WHERE (email = '$email' OR TenNguoiDung = '$email') AND matkhau = '$password'";
    $result = $db->select($sql);

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // lưu thông tin vào session
        $_SESSION['user_id'] = $user['IdNguoiDung'];
        $_SESSION['user_name'] = $user['TenNguoiDung'];
        $_SESSION['user_role'] = $user['quyen'];

        // chuyển hướng dựa trên quyền hạn
        if ($user['quyen'] == 'admin') {
            header("Location: admin_product.php"); // trang quản trị
        } else {
            header("Location: index.php"); // trang chủ người dùng
        }
        exit();
    } else {
        $error = "tên đăng nhập hoặc mật khẩu không chính xác.";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <link rel="icon" href="./public/images/icon_web.png" type="image/icon type">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>đăng nhập - TTP Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
    /* giữ nguyên css bạn đã gửi */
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

    .nav {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        background-color: #ffffff;
        padding: 5px 50px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        display: flex;
        justify-content: space-between;
        align-items: center;
        z-index: 1000;
    }

    .nav-logo img {
        height: 80px;
    }

    .nav-links {
        display: flex;
        gap: 25px;
    }

    .nav-links a {
        text-decoration: none;
        color: #555555;
        font-weight: 600;
        transition: color 0.3s ease;
    }

    .nav-links a:hover {
        color: #f39c12;
    }

    .login-container {
        background-color: #ffffff;
        padding: 40px 30px;
        border-radius: 10px;
        box-shadow: 0 15px 25px rgba(0, 0, 0, 0.2);
        width: 100%;
        max-width: 400px;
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
        padding-right: 40px;
        border: 1px solid #cccccc;
        border-radius: 6px;
    }

    .toggle-password {
        position: absolute;
        right: 12px;
        top: 45px;
        cursor: pointer;
        color: #888888;
    }

    .login-btn {
        width: 100%;
        padding: 14px;
        background-color: #0056b3;
        border: none;
        border-radius: 6px;
        color: white;
        font-weight: bold;
        cursor: pointer;
    }

    .error-msg {
        background-color: #fee2e2;
        color: #dc2626;
        padding: 10px;
        border-radius: 6px;
        margin-bottom: 15px;
        text-align: center;
        font-size: 14px;
    }
    </style>
</head>

<body>
    <div class="nav">
        <a href="index.php" class="nav-logo">
            <img src="public/images/icon_web.png" alt="home">
        </a>
        <div class="nav-links">
            <a href="index.php">trang chủ</a>
            <a href="#">sản phẩm</a>
            <a href="#">liên hệ</a>
        </div>
    </div>

    <div class="flex-grow flex justify-center items-center mt-28 mb-10 px-4">
        <div class="login-container">
            <h2 class="text-2xl font-bold text-center mb-6">đăng nhập</h2>

            <?php if ($error != ""): ?>
            <div class="error-msg"><?php echo $error; ?></div>
            <?php endif; ?>

            <form action="login.php" method="POST">
                <div class="input-group">
                    <label for="email">tên đăng nhập hoặc email</label>
                    <input type="text" id="email" name="email" placeholder="nhập email của bạn" required>
                </div>

                <div class="input-group">
                    <label for="password">mật khẩu</label>
                    <input type="password" id="password" name="password" placeholder="nhập mật khẩu" required>
                    <span class="toggle-password" id="togglePassword">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </span>
                </div>

                <div class="flex justify-between items-center mb-6 text-sm">
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="remember"> nhớ mật khẩu
                    </label>
                    <a href="#" class="text-blue-600 hover:underline">quên mật khẩu?</a>
                </div>

                <button type="submit" class="login-btn hover:bg-blue-700 transition-colors">đăng nhập</button>

                <div class="text-center mt-6 text-sm text-gray-600">
                    chưa có tài khoản? <a href="register.php" class="text-orange-500 font-bold hover:underline">đăng ký
                        ngay</a>
                </div>
            </form>
        </div>
    </div>

    <footer class="bg-gray-900 text-white py-6 mt-auto text-center">
        <p>&copy; 2026 TTP Shop. tất cả quyền được bảo lưu.</p>
    </footer>

    <script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    togglePassword.addEventListener('click', function() {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        this.innerHTML = type === 'text' ?
            '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>' :
            '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>';
    });
    </script>
</body>

</html>