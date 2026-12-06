
<?php
// =====================================
// CÂU 1: IN THÔNG TIN SINH VIÊN
// =====================================

echo "<h2>THÔNG TIN SINH VIÊN</h2>";

echo "Họ tên: Đình Tài<br>";
echo "Ngày sinh: 01/01/2008<br>";
echo "Mã số sinh viên: SV001<br>";

// =====================================
// CÂU 2: KHAI BÁO VÀ IN GIÁ TRỊ 4 BIẾN
// =====================================

$hoten = "Đình Tài";
$masv = "SV001";
$sodienthoai = "0123456789";
$ngaysinh = "01/01/2008";

echo "<h2>THÔNG TIN CÁC BIẾN</h2>";

echo "Họ tên: $hoten<br>";
echo "Mã số sinh viên: $masv<br>";
echo "Số điện thoại: $sodienthoai<br>";
echo "Ngày sinh: $ngaysinh<br>";

// =====================================
// CÂU 3: KHAI BÁO HẰNG KẾT NỐI CSDL
// =====================================

define("HOST", "localhost");
define("DATABASE", "ql_sinhvien");
define("USERNAME", "root");
define("PASSWORD", "");

echo "<h2>THÔNG TIN KẾT NỐI CSDL</h2>";

echo "HOST: " . HOST . "<br>";
echo "DATABASE: " . DATABASE . "<br>";
echo "USERNAME: " . USERNAME . "<br>";
echo "PASSWORD: " . PASSWORD . "<br>";

// =====================================
// CÂU 4: PHÂN BIỆT NHÁY ĐƠN VÀ NHÁY KÉP
// =====================================

echo "<h2>PHÂN BIỆT NHÁY ĐƠN VÀ NHÁY KÉP</h2>";

$ten = "Đình Tài";

echo 'Nháy đơn: Xin chào $ten<br>';
echo "Nháy kép: Xin chào $ten<br>";

// =====================================
// CÂU 5: SỬ DỤNG COMMENT
// =====================================

// Đây là comment một dòng

/*
Đây là comment nhiều dòng.
Dùng để ghi chú và giải thích chương trình.
*/

echo "<h2>HOÀN THÀNH BÀI TẬP PHP</h2>";

?>
