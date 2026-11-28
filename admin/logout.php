<?php
session_start();

// Hủy toàn bộ thông tin session của Admin
unset($_SESSION['admin_user']);
session_destroy();

// Điều hướng về trang đăng nhập
header("Location: login.php?msg=logged_out");
exit;
?>
