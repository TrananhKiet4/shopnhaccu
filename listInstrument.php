<?php
// Bao gồm file kết nối cơ sở dữ liệu
include 'config.php';
include('./includes/link.php');

// ===========================================
// BỔ SUNG: HÀM LẤY DANH SÁCH DANH MỤC
// ===========================================
function getAllCategories()
{
    $pdo = connectDatabase();
    try {
        // Lấy tất cả danh mục từ bảng instrument_categories
        $sql = "SELECT id, category_name FROM instrument_categories ORDER BY id ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // Ghi log lỗi thay vì die() để trang vẫn hoạt động
        error_log("Lỗi truy vấn danh mục: " . $e->getMessage());
        return [];
    }
}

// ===========================================
// HÀM LẤY DANH SÁCH SẢN PHẨM (Đã sửa lỗi biến ở lần trước)
// ===========================================
function getDanhSachInstrument($category_id)
{
    $pdo = connectDatabase();
    try {
        // Sửa truy vấn: Đảm bảo tên bảng là instruments và instrument_images
        $sql = "SELECT p.id, p.name, p.price, 
               (SELECT pi.image FROM instrument_images pi WHERE pi.instrument_id = p.id ORDER BY RAND() LIMIT 1) AS image
        FROM instruments p
        WHERE p.category_id = :category_id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':category_id', $category_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Lỗi truy vấn sản phẩm: " . $e->getMessage());
    }
}

// ===========================================
// LẤY DỮ LIỆU CHÍNH
// ===========================================
// 1. Lấy danh sách danh mục (Cần cho header.php)
$categories = getAllCategories();

// 2. Lấy danh sách sản phẩm theo ID
if (isset($_GET['category_id'])) {
    $category_id = (int)$_GET['category_id'];
    $dsInstrument = getDanhSachInstrument($category_id);
} else {
    die("Không có danh mục nào được chọn.");
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách Nhạc cụ</title>
    <script src="scripts/dsInstrument.js"></script>
    <link rel="stylesheet" href="styles/dsInstrument.css">
</head>

<body>
    <div class="frm-main">
        <?php
        // TRUYỀN DỮ LIỆU DANH MỤC QUA BIẾN $categories cho header.php
        include('./includes/header.php');
        ?>
        <div class="monmoi">
            <div class="dsSP">
                <?php
                // SỬ DỤNG BIẾN $dsInstrument ĐÃ ĐƯỢC LƯU
                if (!empty($dsInstrument)):
                ?>
                    <?php
                    foreach ($dsInstrument as $instrument):
                    ?>
                        <?php
                        $image_url = !empty($instrument['image']) ? htmlspecialchars($instrument['image']) : 'default.jpg';
                        $product_name = htmlspecialchars($instrument['name']);
                        $product_price = number_format($instrument['price'], 0, ',', '.');
                        $product_id = $instrument['id'];
                        ?>

                        <div class="product-item">
                            <a href="instrument.php?instrument_id=<?php echo $product_id; ?>">
                                <img src="<?php echo $image_url; ?>" alt="Hình ảnh <?php echo $product_name; ?>" />
                                <h2><?php echo $product_name; ?></h2>
                                <p><?php echo $product_price . " đ"; ?></p>
                            </a>
                        </div>

                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Không có nhạc cụ nào trong danh mục này.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php include('./includes/footer.php') ?>
</body>

</html>