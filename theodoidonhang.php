<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <link rel="icon" href="./public/images/icon_web.png" type="image/icon type">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Theo dõi đơn hàng - TTPSHOP</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    * {
        transition: all 300ms ease;
    }
    </style>
</head>

<body class="bg-gray-50 text-gray-800">

    <header class="bg-white shadow-md sticky top-0 z-50 py-4">
        <div class="container mx-auto px-4 flex justify-between items-center">
            <a href="index.php" class="text-2xl font-bold text-blue-600">
                <div class="text-2xl font-bold text-blue-600"><img src="public/images/icon_web.png" alt="home"
                        class="w-30 h-20"></div>
            </a>
            <a href="index.php" class="text-gray-500 hover:text-blue-600"><i class="fas fa-arrow-left mr-2"></i> Quay
                lại cửa hàng</a>
        </div>
    </header>

    <main class="container mx-auto px-4 py-8 max-w-4xl">
        <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <h1 class="text-2xl font-bold uppercase tracking-wider">Chi tiết đơn hàng</h1>
            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg font-bold text-sm hover:bg-blue-700">
                <i class="fas fa-headset mr-1"></i> Liên hệ hỗ trợ
            </button>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
            <div class="flex flex-wrap justify-between items-center border-b pb-4 mb-8 gap-4">
                <div>
                    <p class="text-sm text-gray-500">Mã đơn hàng</p>
                    <p class="font-black text-xl text-blue-600">#TTP-04052006</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Ngày đặt hàng</p>
                    <p class="font-bold">01/02/2026</p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-500">Dự kiến giao hàng</p>
                    <p class="font-bold text-green-600">03/02/2026</p>
                </div>
            </div>

            <div class="relative px-4 sm:px-10 mb-4">
                <div class="absolute left-0 top-6 transform -translate-y-1/2 w-full h-1.5 bg-gray-200 z-0 rounded-full">
                </div>

                <div class="absolute left-0 top-6 transform -translate-y-1/2 w-2/3 h-1.5 bg-blue-600 z-0 rounded-full">
                </div>

                <div class="relative z-10 flex justify-between">
                    <div class="flex flex-col items-center">
                        <div
                            class="w-12 h-12 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold shadow-md shadow-blue-200">
                            <i class="fas fa-receipt text-xl"></i>
                        </div>
                        <p class="text-xs sm:text-sm font-bold mt-3 text-blue-600 text-center">Đã đặt hàng<br><span
                                class="text-[10px] font-normal text-gray-500">12:30 - 01/02</span></p>
                    </div>

                    <div class="flex flex-col items-center">
                        <div
                            class="w-12 h-12 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold shadow-md shadow-blue-200">
                            <i class="fas fa-box-open text-xl"></i>
                        </div>
                        <p class="text-xs sm:text-sm font-bold mt-3 text-blue-600 text-center">Đã đóng gói<br><span
                                class="text-[10px] font-normal text-gray-500">15:45 - 01/02</span></p>
                    </div>

                    <div class="flex flex-col items-center">
                        <div
                            class="w-12 h-12 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold shadow-lg shadow-blue-300 ring-4 ring-blue-100 animate-pulse">
                            <i class="fas fa-truck-fast text-xl"></i>
                        </div>
                        <p class="text-xs sm:text-sm font-bold mt-3 text-blue-600 text-center">Đang giao hàng<br><span
                                class="text-[10px] font-normal text-gray-500">Đang cập nhật</span></p>
                    </div>

                    <div class="flex flex-col items-center">
                        <div
                            class="w-12 h-12 rounded-full bg-gray-200 text-gray-400 flex items-center justify-center font-bold border-2 border-white">
                            <i class="fas fa-check text-xl"></i>
                        </div>
                        <p class="text-xs sm:text-sm font-semibold mt-3 text-gray-400 text-center">Giao thành công</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <div class="lg:col-span-2 space-y-4">
                <h3 class="font-bold text-lg mb-2">Sản phẩm đã mua</h3>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex gap-4">
                    <img src="./public/images/ao.jpg" alt="Product" class="w-24 h-28 object-cover rounded-lg border">
                    <div class="flex-1 flex flex-col justify-between">
                        <div>
                            <h4 class="font-bold text-gray-800 line-clamp-2">Áo thun tay lỡ form rộng phong cách Hàn
                                Quốc</h4>
                            <p class="text-sm text-gray-500 mt-1">Phân loại: Đen, Size L</p>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm font-semibold text-gray-600">x 2</span>
                            <span class="font-bold text-red-600">178.000đ</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex gap-4">
                    <img src="./public/images/giay.jpg" alt="Product" class="w-24 h-28 object-cover rounded-lg border">
                    <div class="flex-1 flex flex-col justify-between">
                        <div>
                            <h4 class="font-bold text-gray-800 line-clamp-2">Giày Sneaker Nam Thể Thao Siêu Nhẹ</h4>
                            <p class="text-sm text-gray-500 mt-1">Phân loại: Trắng, Size 42</p>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm font-semibold text-gray-600">x 1</span>
                            <span class="font-bold text-red-600">250.000đ</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-6">
                    <h3 class="font-bold text-lg mb-4 flex items-center gap-2"><i
                            class="fas fa-map-marker-alt text-blue-600"></i> Địa chỉ nhận hàng</h3>
                    <p class="font-bold text-gray-800">Trọng HandSome :))</p>
                    <p class="text-sm text-gray-600 mt-1">(+84) 0912 345 678</p>
                    <p class="text-sm text-gray-600 mt-2">123 Đường ABC, Quận XYZ, TP. HCM</p>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <h3 class="font-bold text-lg mb-4 flex items-center gap-2"><i
                            class="fas fa-file-invoice-dollar text-blue-600"></i> Thanh toán</h3>
                    <div class="space-y-3 text-sm text-gray-600 border-b pb-4 mb-4">
                        <div class="flex justify-between">
                            <span>Tạm tính:</span>
                            <span class="font-semibold text-gray-800">10 jack</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Phí vận chuyển:</span>
                            <span class="font-semibold text-gray-800">30k</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Giảm giá (Voucher):</span>
                            <span class="font-semibold text-green-600">-20k</span>
                        </div>
                    </div>
                    <div class="flex justify-between items-end">
                        <span class="font-bold text-gray-800">Tổng cộng:</span>
                        <span class="text-2xl font-black text-red-600">tự tính :))</span>
                    </div>
                    <p class="text-xs text-center text-gray-400 mt-4 italic">Phương thức: Thanh toán khi nhận hàng (COD)
                    </p>
                </div>
            </div>
        </div>
    </main>

</body>

</html>