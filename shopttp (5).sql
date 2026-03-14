-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1:3306
-- Thời gian đã tạo: Th3 11, 2026 lúc 02:43 PM
-- Phiên bản máy phục vụ: 5.7.40
-- Phiên bản PHP: 8.0.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `shopttp`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cart`
--

DROP TABLE IF EXISTS `cart`;
CREATE TABLE IF NOT EXISTS `cart` (
  `idCart` int(11) NOT NULL AUTO_INCREMENT,
  `MaSanPham` int(11) NOT NULL,
  `ngayTao` date NOT NULL,
  `trangThai` varchar(100) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `TongTien` decimal(10,0) NOT NULL,
  `IdNguoiDung` int(11) NOT NULL,
  PRIMARY KEY (`idCart`),
  KEY `fk_giohang` (`IdNguoiDung`),
  KEY `fk_card_sp` (`MaSanPham`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `categrories`
--

DROP TABLE IF EXISTS `categrories`;
CREATE TABLE IF NOT EXISTS `categrories` (
  `MaDanhMuc` int(11) NOT NULL AUTO_INCREMENT,
  `TenDanhMuc` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `MoTa` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  PRIMARY KEY (`MaDanhMuc`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

--
-- Đang đổ dữ liệu cho bảng `categrories`
--

INSERT INTO `categrories` (`MaDanhMuc`, `TenDanhMuc`, `MoTa`) VALUES
(1, 'Quần', 'Quần là trang phục mặc ở phần dưới cơ thể, dùng để che và bảo vệ chân, đồng thời tạo phong cách thời trang.'),
(2, 'Áo', 'Áo là trang phục mặc ở phần trên cơ thể, giúp bảo vệ cơ thể và thể hiện phong cách cá nhân.'),
(3, 'Giày', 'Giày là sản phẩm dùng để bảo vệ bàn chân và hỗ trợ di chuyển.'),
(4, 'Phụ Kiện', 'Phụ kiện là các sản phẩm đi kèm với trang phục để làm nổi bật phong cách và tăng tính thẩm mỹ.');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `product`
--

DROP TABLE IF EXISTS `product`;
CREATE TABLE IF NOT EXISTS `product` (
  `MaSanPham` int(11) NOT NULL AUTO_INCREMENT,
  `TenSanPham` varchar(100) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `GiaSanPham` decimal(10,0) NOT NULL,
  `hinh` varchar(1000) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `MoTa` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `MaDanhMuc` int(11) NOT NULL,
  `SaoTrungBinh` float NOT NULL,
  `TongDanhGia` int(11) NOT NULL,
  PRIMARY KEY (`MaSanPham`),
  KEY `fk_sp_dm` (`MaDanhMuc`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

--
-- Đang đổ dữ liệu cho bảng `product`
--

INSERT INTO `product` (`MaSanPham`, `TenSanPham`, `GiaSanPham`, `hinh`, `MoTa`, `MaDanhMuc`, `SaoTrungBinh`, `TongDanhGia`) VALUES
(1, 'Quần', '5000', 'quan.jpg', 'quần đẹp', 1, 0, 0),
(2, 'áo', '50000', 'ao.jpg', 'xấu', 2, 0, 0),
(3, 'Giày Sneaker Thể Thao', '20000', 'giay.jpg', 'vô cùng lộng lẫy', 3, 0, 0),
(4, 'Túi Xách Da Cao Cấp', '40000', 'phukien.jpg', 'đẹp kinh', 4, 0, 0),
(6, 'quần kaki', '8888888', 'quan3.jpg', 'kinh vãi', 1, 0, 0);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `review`
--

DROP TABLE IF EXISTS `review`;
CREATE TABLE IF NOT EXISTS `review` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `MaSanPham` int(11) NOT NULL,
  `IdNguoiDung` int(11) NOT NULL,
  `NoiDung` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `SoSao` int(11) NOT NULL,
  `NgayBinhLuan` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_rv_sp` (`MaSanPham`),
  KEY `fk_rv_nd` (`IdNguoiDung`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `user`
--

DROP TABLE IF EXISTS `user`;
CREATE TABLE IF NOT EXISTS `user` (
  `IdNguoiDung` int(11) NOT NULL AUTO_INCREMENT,
  `TenNguoiDung` varchar(100) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `email` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `matkhau` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `quyen` enum('admin','user') COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT 'user',
  `diachi` varchar(100) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  PRIMARY KEY (`IdNguoiDung`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

--
-- Đang đổ dữ liệu cho bảng `user`
--

INSERT INTO `user` (`IdNguoiDung`, `TenNguoiDung`, `email`, `matkhau`, `quyen`, `diachi`) VALUES
(1, 'ngobathang', 'nguyenvana@gmail.com', '123', 'admin', '120 uyên lãng'),
(2, 'nguyễn văn b', 'nguyenvanb@gmail.com', '123', 'user', '123 Thủ đức'),
(3, 'ngô bá thắng', 'ngobathang@gmail.com', '123', 'user', 'chưa cập nhật'),
(4, 'độ mixi', 'mixi@gmail.com', '123', 'user', 'chưa cập nhật');

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `fk_card_sp` FOREIGN KEY (`MaSanPham`) REFERENCES `product` (`MaSanPham`),
  ADD CONSTRAINT `fk_giohang` FOREIGN KEY (`IdNguoiDung`) REFERENCES `user` (`IdNguoiDung`);

--
-- Các ràng buộc cho bảng `product`
--
ALTER TABLE `product`
  ADD CONSTRAINT `fk_sp_dm` FOREIGN KEY (`MaDanhMuc`) REFERENCES `categrories` (`MaDanhMuc`);

--
-- Các ràng buộc cho bảng `review`
--
ALTER TABLE `review`
  ADD CONSTRAINT `fk_rv_nd` FOREIGN KEY (`IdNguoiDung`) REFERENCES `user` (`IdNguoiDung`),
  ADD CONSTRAINT `fk_rv_sp` FOREIGN KEY (`MaSanPham`) REFERENCES `product` (`MaSanPham`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
