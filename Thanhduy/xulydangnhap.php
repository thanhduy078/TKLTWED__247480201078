
<?php
// Khai báo thông tin database
$server = "localhost";
$username = "root";
$password = "";
$dbname = "QUANLYKHACHSAN";

// Kết nối database
$conn = mysqli_connect($server, $username, $password, $dbname);

// Kiểm tra kết nối
if (!$conn) {
    die("Không kết nối được: " . mysqli_connect_error());
}

// Sử dụng tiếng Việt
mysqli_query($conn, "SET NAMES UTF8");

// Lấy dữ liệu từ form
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $tendangnhap = $_POST['tendangnhap'];
    $matkhau = $_POST['matkhau'];

    // Kiểm tra tài khoản
    $sql = "SELECT * FROM TAI_KHOAN
            WHERE TEN_DANG_NHAP='$tendangnhap'
            AND MatKhau='$matkhau'";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        echo "Đăng nhập thành công!";
    } else {
        echo "Tên đăng nhập hoặc mật khẩu không đúng!";
    }
}

// Đóng kết nối
mysqli_close($conn);
?>
