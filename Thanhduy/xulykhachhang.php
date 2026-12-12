
<?php
// Khai báo thông tin database
$server = "localhost";
$username = "root";
$password = "";
$dbname = "QUANLYKHACHSAN";

// Kết nối database
$conn = mysqli_connect($server, $username, $password, $dbname);

if (!$conn) {
    die("Không kết nối được: " . mysqli_connect_error());
}

// Sử dụng tiếng Việt
mysqli_query($conn, "SET NAMES UTF8");

// Lấy dữ liệu từ form
$soCMND = "";
$hoTen = "";
$diaChi = "";
$gioiTinh = "";
$sdt = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST['SO_CMND'])) {
        $soCMND = mysqli_real_escape_string($conn, $_POST['SO_CMND']);
    }

    if (isset($_POST['HoTen'])) {
        $hoTen = mysqli_real_escape_string($conn, $_POST['HoTen']);
    }

    if (isset($_POST['DiaChi'])) {
        $diaChi = mysqli_real_escape_string($conn, $_POST['DiaChi']);
    }

    if (isset($_POST['GioiTinh'])) {
        $gioiTinh = mysqli_real_escape_string($conn, $_POST['GioiTinh']);
    }

    if (isset($_POST['SDT'])) {
        $sdt = mysqli_real_escape_string($conn, $_POST['SDT']);
    }

    // Thêm khách hàng
    if (isset($_POST['them'])) {

        $sql = "INSERT INTO KHACH_HANG
        (SO_CMND, HoTen, DiaChi, GioiTinh, SDT)
        VALUES ('$soCMND', '$hoTen', '$diaChi',
        '$gioiTinh', '$sdt')";

        if (mysqli_query($conn, $sql)) {
            echo "Thêm khách hàng thành công!";
        } else {
            echo "Thêm thất bại: " . mysqli_error($conn);
        }
    }

    // Cập nhật khách hàng
    if (isset($_POST['sua'])) {

        $sql = "UPDATE KHACH_HANG
        SET HoTen='$hoTen',
            DiaChi='$diaChi',
            GioiTinh='$gioiTinh',
            SDT='$sdt'
        WHERE SO_CMND='$soCMND'";

        if (mysqli_query($conn, $sql)) {
            echo "Cập nhật khách hàng thành công!";
        } else {
            echo "Cập nhật thất bại: " . mysqli_error($conn);
        }
    }

    // Xóa khách hàng
    if (isset($_POST['xoa'])) {

        $sql = "DELETE FROM KHACH_HANG
                WHERE SO_CMND='$soCMND'";

        if (mysqli_query($conn, $sql)) {
            echo "Xóa khách hàng thành công!";
        } else {
            echo "Xóa thất bại: " . mysqli_error($conn);
        }
    }

    // Xuất danh sách khách hàng
    if (isset($_POST['xem'])) {

        $sql = "SELECT * FROM KHACH_HANG";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {

            echo "<h2>DANH SÁCH KHÁCH HÀNG</h2>";
            echo "<table border='1' cellpadding='10'>";
            echo "<tr>
                    <th>Số CMND</th>
                    <th>Họ tên</th>
                    <th>Địa chỉ</th>
                    <th>Giới tính</th>
                    <th>Số điện thoại</th>
                  </tr>";

            while ($row = mysqli_fetch_array($result)) {

                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['SO_CMND']) . "</td>";
                echo "<td>" . htmlspecialchars($row['HoTen']) . "</td>";
                echo "<td>" . htmlspecialchars($row['DiaChi']) . "</td>";
                echo "<td>" . htmlspecialchars($row['GioiTinh']) . "</td>";
                echo "<td>" . htmlspecialchars($row['SDT']) . "</td>";
                echo "</tr>";
            }

            echo "</table>";

            mysqli_free_result($result);

        } else {
            echo "Không có khách hàng!";
        }
    }
}

// Đóng kết nối database
mysqli_close($conn);
?>
