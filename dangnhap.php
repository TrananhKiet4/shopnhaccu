<?php
// session_start() và require config.php đã được xử lý an toàn trong file config.php
require 'config.php';
include('./includes/link.php');

$emailError = '';
$passwordError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Kết nối cơ sở dữ liệu
    $conn = connectDatabase();

    // Kiểm tra email và mật khẩu không rỗng
    if (empty($email)) {
        $emailError = 'Vui lòng nhập email.';
    }

    if (empty($password)) {
        $passwordError = 'Vui lòng nhập mật khẩu.';
    }

    if (empty($emailError) && empty($passwordError)) {
        // Truy vấn người dùng từ cơ sở dữ liệu
        // Giả định bảng người dùng là 'users'
        $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE email = :email");
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // Kiểm tra mật khẩu (Sử dụng hash là tốt nhất, nhưng ở đây dùng so sánh chuỗi theo code của bạn)
            if ($password === $user['password']) {
                // ĐÃ XÓA session_start() THỪA Ở ĐÂY!
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                // Kiểm tra vai trò và điều hướng
                if ($user['role'] == 0) {
                    // Admin
                    echo '<script>alert("Đăng nhập thành công với vai trò Admin!"); window.location.replace("./admin/admin.php");</script>';
                    // Bạn đang hủy session cho Admin. Nếu muốn giữ phiên, hãy xóa session_unset và session_destroy.
                    session_unset();
                    session_destroy();
                } else {
                    // User
                    echo '<script>alert("Đăng nhập thành công!"); window.location.replace("index.php");</script>';
                }
                exit();
            } else {
                $passwordError = 'Mật khẩu không chính xác.';
            }
        } else {
            $emailError = 'Email không tồn tại.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập</title>
    <link rel="stylesheet" href="styles/dangnhap.css">
    <link rel="stylesheet" href="styles/main.css">
    <script src="scripts/dangnhap.js"></script>

</head>

<body>
    <div class="frm-main">
        <?php include('./includes/header.php') ?>
        <section class="checkout">
            <div class="container">
                <h4>Đăng nhập</h4>
                <form id="checkoutForm" action="dangnhap.php" method="post">
                    <div class="row">
                        <div class="checkout__input">
                            <p>Email<span>*</span></p>
                            <input type="text" id="emailInput" name="email" value="<?php echo htmlspecialchars($email ?? '', ENT_QUOTES); ?>">
                            <div class="error-message"><?php echo $emailError; ?></div>
                        </div>
                        <div class="checkout__input">
                            <p>Mật khẩu<span>*</span></p>
                            <input type="password" id="matkhauInput" name="password">
                            <div class="error-message"><?php echo $passwordError; ?></div>
                        </div>
                    </div>
                    <div class="checkout__order">
                        <button type="submit" class="site-btn">Đăng nhập</button>
                        <p>hoặc</p>
                        <button type="button" class="newcreat-btn" id="createAccountBtn">Tạo tài khoản</button>
                    </div>
                </form>

            </div>
        </section>
    </div>
    <?php include('./includes/footer.php') ?>
</body>

</html>