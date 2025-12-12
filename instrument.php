<?php
session_start();
require('config.php');
include('./includes/link.php');

// 1. Lấy và kiểm tra ID nhạc cụ
if (isset($_GET['instrument_id']) && is_numeric($_GET['instrument_id'])) {
    $instrument_id = (int)$_GET['instrument_id'];
} else {
    die('Lỗi: ID nhạc cụ không hợp lệ hoặc thiếu. Vui lòng kiểm tra URL.');
}

// 2. Kết nối CSDL và lấy thông tin nhạc cụ
$conn = connectDatabase();
$product = null;
$images = [];

if ($conn) {
    try {
        // TRUY VẤN CHÍNH: Lấy thông tin sản phẩm từ bảng 'instruments'
        // Đảm bảo tên các cột (name, price, description) là chính xác
        $sql = "SELECT p.*, p.name, p.price, p.description 
                FROM instruments p 
                WHERE p.id = :instrument_id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':instrument_id', $instrument_id, PDO::PARAM_INT);
        $stmt->execute();
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        // TRUY VẤN ẢNH: Lấy tất cả ảnh từ bảng 'instrument_images'
        $query = "SELECT image FROM instrument_images WHERE instrument_id = :instrument_id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':instrument_id', $instrument_id, PDO::PARAM_INT);
        $stmt->execute();
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $images[] = $row['image'];
        }
    } catch (PDOException $e) {
        // Bẫy lỗi: Thông báo lỗi CSDL nếu truy vấn thất bại (ví dụ: sai tên bảng/cột)
        error_log("Database error in instrument.php: " . $e->getMessage());
        die("
            <div style='border: 3px solid orange; padding: 20px; margin: 20px; background-color: #ffe; color: #333;'>
                <h2>🚨 LỖI HIỂN THỊ DỮ LIỆU NHẠC CỤ 🚨</h2>
                <p>Truy vấn CSDL thất bại. Vui lòng kiểm tra lại: Tên bảng <code>instruments</code> và <code>instrument_images</code>, và các tên cột.</p>
                <p>Chi tiết lỗi CSDL: <strong>" . $e->getMessage() . "</strong></p>
            </div>
        ");
    }
}

// 3. KIỂM TRA DỮ LIỆU SẢN PHẨM TRẢ VỀ
if (!$product) {
    // Nếu không tìm thấy sản phẩm, dừng lại và thông báo lỗi
    die('
        <div style="text-align: center; margin-top: 50px;">
            <h2>❌ KHÔNG TÌM THẤY SẢN PHẨM ❌</h2>
            <p>Không tìm thấy Nhạc cụ có ID = ' . $instrument_id . '. Vui lòng kiểm tra ID trên URL hoặc dữ liệu trong bảng <code>instruments</code>.</p>
            <a href="index.php">Quay lại Trang chủ</a>
        </div>
    ');
}

// ===============================================
// 4. XỬ LÝ THÊM SẢN PHẨM VÀO GIỎ HÀNG (Giữ nguyên logic)
// ... (Logic POST add_to_cart đã được giữ nguyên và chạy ổn nếu CSDL ok)
// ...

if (isset($_POST['add_to_cart'])) {
    if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
        echo '<script>alert("Bạn cần đăng nhập để thêm sản phẩm vào giỏ hàng!"); window.location.href="dangnhap.php";</script>';
        exit;
    }

    $user_id = $_SESSION['user_id'];
    $quantity = (int)$_POST['quantity'];
    $product_id_in_cart = $instrument_id;

    if ($quantity < 1) {
        $quantity = 1;
    }

    // Lấy kết nối CSDL
    $conn = connectDatabase();

    // Kiểm tra nếu sản phẩm đã có trong giỏ hàng
    $check_sql = "SELECT * FROM cart WHERE user_id = :user_id AND instrument_id = :product_id";
    $stmt_check = $conn->prepare($check_sql);
    $stmt_check->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt_check->bindParam(':product_id', $product_id_in_cart, PDO::PARAM_INT);
    $stmt_check->execute();

    if ($stmt_check->rowCount() > 0) {
        // Cập nhật số lượng
        $update_sql = "UPDATE cart SET quantity = quantity + :quantity WHERE user_id = :user_id AND instrument_id = :product_id";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bindParam(':quantity', $quantity, PDO::PARAM_INT);
        $update_stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $update_stmt->bindParam(':product_id', $product_id_in_cart, PDO::PARAM_INT);
        $update_stmt->execute();
    } else {
        // Thêm mới (Sử dụng cột instrument_id để nhất quán)
        $insert_sql = "INSERT INTO cart (user_id, instrument_id, quantity) VALUES (:user_id, :product_id, :quantity)";
        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $insert_stmt->bindParam(':product_id', $product_id_in_cart, PDO::PARAM_INT);
        $insert_stmt->bindParam(':quantity', $quantity, PDO::PARAM_INT);
        $insert_stmt->execute();
    }

    echo '<script>alert("' . htmlspecialchars($product['name']) . ' đã được thêm vào giỏ hàng!"); window.location.href="giohang.php";</script>';
    exit;
}
// ===============================================

// 5. HIỂN THỊ HTML CHI TIẾT SẢN PHẨM
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết: <?php echo htmlspecialchars($product['name']); ?></title>
    <link rel="stylesheet" href="styles/main.css">
    <link rel="stylesheet" href="styles/instrument.css">
</head>

<body>
    <div class="frm-main">
        <?php include('./includes/header.php') ?>

        <div class="main_content product-detail-container">
            <div class="product-info-wrap">

                <div class="product-images">
                    <?php if (!empty($images)): ?>
                        <div class="main-image">
                            <?php
                            $main_image_url = htmlspecialchars($images[0]);
                            if (strpos($main_image_url, '/') === false && strpos($main_image_url, '.') !== false) {
                                $main_image_url = './images/' . $main_image_url;
                            }
                            ?>
                            <img id="main-product-image" src="<?php echo $main_image_url; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        </div>

                        <div class="thumbnail-gallery">
                            <?php foreach ($images as $index => $img):
                                $thumb_url = htmlspecialchars($img);
                                if (strpos($thumb_url, '/') === false && strpos($thumb_url, '.') !== false) {
                                    $thumb_url = './images/' . $thumb_url;
                                }
                            ?>
                                <img src="<?php echo $thumb_url; ?>"
                                    alt="Thumbnail <?php echo $index + 1; ?>"
                                    class="thumbnail <?php echo ($index == 0) ? 'active-thumb' : ''; ?>"
                                    onclick="changeMainImage('<?php echo $thumb_url; ?>', this)">
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="main-image">
                            <p>Không có hình ảnh cho nhạc cụ này.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="product-details">
                    <h1><?php echo htmlspecialchars($product['name']); ?></h1>

                    <p class="price">Giá: <span><?php echo number_format($product['price'], 0, ',', '.'); ?> đ</span></p>

                    <form action="instrument.php?instrument_id=<?php echo $instrument_id; ?>" method="POST" class="add-to-cart-form">
                        <div class="quantity-control">
                            <label for="quantity">Số lượng:</label>
                            <div class="pro-qty">
                                <span class="qty-btn" onclick="giamsl(event, 'quantity')">-</span>
                                <input type="number" id="quantity" name="quantity" value="1" min="1" max="99" required>
                                <span class="qty-btn" onclick="tangsl(event, 'quantity')">+</span>
                            </div>
                        </div>
                        <div class="btnthemGH">
                            <button type="submit" name="add_to_cart" class="btn-cart">
                                Thêm vào giỏ hàng
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="product-description">
                <h2>Mô tả Sản phẩm</h2>
                <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
            </div>

        </div>

        <?php include('./includes/footer.php') ?>
    </div>

    <script src="scripts/instrument.js"></script>
</body>

</html>