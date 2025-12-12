<?php
// session_start() đã được xử lý an toàn trong config.php
require('config.php'); // Kết nối cơ sở dữ liệu
include('./includes/link.php');


// 1. KIỂM TRA ĐĂNG NHẬP VÀ GIỎ HÀNG
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    header('Location: dangnhap.php');
    exit;
}

$user_id = $_SESSION['user_id']; // Lấy user_id từ session
$conn = connectDatabase();

// --- KIỂM TRA KẾT NỐI CSDL ---
if (!$conn) {
    die("LỖI KẾT NỐI CSDL. Vui lòng kiểm tra file config.php.");
}
// ------------------------------


// ===================================
// Xử lý CẬP NHẬT SỐ LƯỢNG (Form POST)
// ===================================
if (isset($_POST['update_cart']) && is_array($_POST['quantity'])) {
    foreach ($_POST['quantity'] as $cart_id => $quantity) {
        $cart_id = (int)$cart_id;
        $quantity = max(1, (int)$quantity); // Đảm bảo số lượng >= 1

        if ($cart_id > 0) {
            $sql = "UPDATE cart SET quantity = :quantity WHERE id = :cart_id AND user_id = :user_id";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':quantity', $quantity, PDO::PARAM_INT);
            $stmt->bindParam(':cart_id', $cart_id, PDO::PARAM_INT);
            $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
            $stmt->execute();
        }
    }
    // Sử dụng JavaScript để tránh lỗi header khi có output trước đó
    echo '<script>window.location.href="giohang.php";</script>';
    exit;
}


// ===================================
// Xử lý XÓA SẢN PHẨM (GET request - Tải lại trang)
// ===================================
if (isset($_GET['delete'])) {
    $cart_id = (int)$_GET['delete'];
    if ($cart_id > 0) {
        $sql = "DELETE FROM cart WHERE id = :cart_id AND user_id = :user_id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':cart_id', $cart_id, PDO::PARAM_INT);
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
    }
    echo '<script>window.location.href="giohang.php";</script>';
    exit;
}


// =============================================================
// LẤY TẤT CẢ SẢN PHẨM TRONG GIỎ HÀNG (HTML hiển thị)
// =============================================================
try {
    $sql = "SELECT 
                c.id AS cart_id, 
                p.id AS product_id, 
                p.name AS name, 
                p.price AS price, 
                c.quantity, 
                (p.price * c.quantity) AS total
            FROM 
                cart c
            JOIN 
                instruments p ON c.instrument_id = p.id 
            WHERE 
                c.user_id = :user_id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->execute();
    $cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Tính tổng tiền
    $total_price = array_sum(array_column($cart_items, 'total'));
} catch (PDOException $e) {
    error_log("Cart Query Error: " . $e->getMessage());
    $cart_items = []; // Giỏ hàng trống nếu có lỗi CSDL
    $total_price = 0;
    // Tùy chọn: die() hoặc hiển thị thông báo lỗi thân thiện hơn ở đây.
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ hàng Nhạc cụ</title>
    <link rel="stylesheet" href="styles/giohang.css">
    <link rel="stylesheet" href="styles/main.css">
</head>

<body>
    <div class="frm-main">
        <?php include('./includes/header.php') ?>
        <div class="main_content">
            <h2>Giỏ hàng Nhạc cụ của bạn</h2>

            <?php if (empty($cart_items)): ?>
                <p style="text-align: center;">Giỏ hàng của bạn đang trống. <a href="index.php">Tiếp tục mua sắm</a></p>
            <?php else: ?>

                <form action="giohang.php" method="POST" class="cart-form">
                    <table class="cart-table" border="1">
                        <thead>
                            <tr>
                                <th>Sản phẩm</th>
                                <th>Đơn giá</th>
                                <th>Số lượng</th>
                                <th>Thành tiền</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($cart_items as $item):
                            ?>
                                <tr data-cart-id="<?php echo $item['cart_id']; ?>">
                                    <td style="text-align: left;">
                                        <a href="instrument.php?instrument_id=<?php echo $item['product_id']; ?>">
                                            <?php echo htmlspecialchars($item['name']); ?>
                                        </a>
                                    </td>
                                    <td class="item-price" data-price="<?php echo $item['price']; ?>">
                                        <?php echo number_format($item['price'], 0, ',', '.'); ?> đ
                                    </td>
                                    <td>
                                        <input type="number"
                                            name="quantity[<?php echo $item['cart_id']; ?>]"
                                            value="<?php echo $item['quantity']; ?>"
                                            min="1"
                                            style="width: 60px; text-align: center;">
                                    </td>
                                    <td class="item-total" id="total-<?php echo $item['cart_id']; ?>">
                                        <?php echo number_format($item['total'], 0, ',', '.'); ?> đ
                                    </td>
                                    <td>
                                        <a href="giohang.php?delete=<?php echo $item['cart_id']; ?>"
                                            onclick="return confirm('Bạn có chắc chắn muốn xóa nhạc cụ này khỏi giỏ hàng?');"
                                            class="btn-delete">X</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                            <tr class="total-row">
                                <td colspan="3" style="text-align: right; padding-right: 20px;">Tổng cộng</td>
                                <td id="grand-total" style="font-weight: bold; color: #cc0000;"><?php echo number_format($total_price, 0, ',', '.'); ?> đ</td>
                                <td></td>
                            </tr>

                        </tbody>
                    </table>

                    <div class="cart-summary update-area">
                        <div class="cart-actions">
                            <button type="submit" name="update_cart" class="btn-update">CẬP NHẬT GIỎ HÀNG</button>
                        </div>
                    </div>
                </form>

                <div class="cart-summary checkout-area">
                    <div class="cart-actions">
                        <form action="giaohang.php" method="POST" class="checkout-form">
                            <button type="submit" class="btn-checkout">TIẾN HÀNH THANH TOÁN</button>
                        </form>
                    </div>
                </div>

            <?php endif; ?>
        </div>
    </div>
    <?php include('./includes/footer.php') ?>

</body>

</html>