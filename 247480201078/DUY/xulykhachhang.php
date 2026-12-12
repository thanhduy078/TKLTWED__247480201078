
<?php
$conn = mysqli_connect("localhost","root","","QUANLYKHACHSAN");
mysqli_query($conn,"SET NAMES UTF8");

$tb = "";

// THÊM
if(isset($_POST['them']))
{
    $cmnd = $_POST['cmnd'];
    $ten = $_POST['hoten'];
    $dc = $_POST['diachi'];
    $gt = $_POST['gioitinh'];
    $sdt = $_POST['sdt'];

    $sql = "INSERT INTO KHACH_HANG
    VALUES('$cmnd','$ten','$dc','$gt','$sdt')";

    if(mysqli_query($conn,$sql))
        $tb = "Thêm thành công!";
    else
        $tb = "Thêm không thành công!";
}

// SỬA
if(isset($_POST['sua']))
{
    $cmnd = $_POST['cmnd'];
    $ten = $_POST['hoten'];
    $dc = $_POST['diachi'];
    $gt = $_POST['gioitinh'];
    $sdt = $_POST['sdt'];

    $sql = "UPDATE KHACH_HANG SET
    HoTen='$ten', DiaChi='$dc',
    GioiTinh='$gt', SDT='$sdt'
    WHERE SO_CMND='$cmnd'";

    if(mysqli_query($conn,$sql))
        $tb = "Sửa thành công!";
    else
        $tb = "Sửa không thành công!";
}

// XÓA
if(isset($_POST['xoa']))
{
    $cmnd = $_POST['cmnd'];

    $sql = "DELETE FROM KHACH_HANG
    WHERE SO_CMND='$cmnd'";

    mysqli_query($conn,$sql);

    if(mysqli_affected_rows($conn)>0)
        $tb = "Xóa thành công!";
    else
        $tb = "Khách hàng không tồn tại!";
}
?>

